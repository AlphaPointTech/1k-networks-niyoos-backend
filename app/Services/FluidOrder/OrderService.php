<?php

namespace App\Services\FluidOrder;

use App\Events\OrderCancelled;
use App\Events\OrderCreated;
use App\Events\OrderUpdated;
use App\Exceptions\ServiceException;
use App\Jobs\Order\PointsEarnJob;
use App\Jobs\Order\RefundPaymentsJob;
use App\Jobs\Order\ReversePointsJob;
use App\Models\Cart;
use App\Models\LoyaltyPoint;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemDiscount;
use App\Models\OrderItemTax;
use App\Models\OrderPayment;
use App\Models\PosUser;
use App\Models\Preorder;
use App\Models\Store;
use App\Models\OrderMeta;
use App\Services\CoinMaster\Dtos\PointDto;
use App\Services\CoinMaster\PointsCalculator;
use App\Services\CoinMaster\PointsService;
use App\Services\CustomerService;
use App\Services\FluidOrder\Dtos\PaymentsDto;
use App\Services\FluidOrder\Dtos\OrderMetaDto;
use App\Services\Preorder\PreorderService;
use App\Services\RapidCart\CartService;
use App\Services\RapidCart\MetaDto;
use App\Services\Service;
use App\Services\SqsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderService extends Service
{
    public function create(Cart $cart, PaymentsDto $paymentsDto, string $hash, OrderMetaDto $orderMetaDto): Order
    {
        $cartService = new CartService();
        $metaDto = new MetaDto();
        $metaDto->deviceId = $orderMetaDto->deviceId;
        $cartService->build($cart, $metaDto);
        if (!$cart->valid || $cart->hash != $hash) {
            throw new ServiceException("Cart has been modified or has errors");
        }
        // else if ($cart->total + $cart->discount < 100) {
        //     throw new ServiceException("Minimum order value should be Rs 100");
        // }
        $order = CartMapper::get($cart, $paymentsDto, $orderMetaDto);
        $this->persist($order);
        $cartService->destroy($cart, $order);
        return $order;
    }

    public function upsert(array $posOrder, Store $store, PosUser $posUser)
    {
        $order = Order::with('items', 'payments')->where('id', $posOrder['id'])->first();
        if (!empty($order) && $order->store_id != $store->id) {
            throw new ServiceException("This is not your order. You are reported for trying to break the system.");
        }
        if (empty($order) || in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])) {
            $order = PosMapper::get($posOrder, $order, $posUser);
            if (!empty($posOrder['customer'])) {
                $customer = (new CustomerService())->upsert($store, $posOrder['customer']);
                $order->customer()->associate($customer);
            }
            $this->persist($order);
        }
        return $order;
    }

    private function validate(Order $order)
    {
        if ($order->isDirty('status')) {
            if ($order->status == Order::STATUS_CANCELLED) {
                if (!in_array($order->getOriginal('status'), [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])) {
                    throw new ServiceException("Too Late for cancellation");
                } else if ($order->payments->where('method', OrderPayment::METHOD_ONLINE)->where('status', OrderPayment::STATUS_COMPLETED)->isNotEmpty()) {
                    throw new ServiceException("Order with completed Payments cannot be cancelled");
                }
            }
        }

        if ($order->status == Order::STATUS_FULFILLED) {
            $paid = $order->payments->where('status', OrderPayment::STATUS_COMPLETED)->sum('value');
            if ($paid < $order->total) {
                throw new ServiceException("Invalid Payments Sum for fulfilled order");
            }
        }
    }

    private function persist(Order $order)
    {
        $this->validate($order);

        $taxes = $order->items->pluck('taxes')->flatten();
        $discounts = $order->items->pluck('discounts')->flatten();
        $isUpdated = $order->exists;
        DB::transaction(function () use ($order, $taxes, $discounts, $isUpdated) {
            if (!empty($order->shippingAddress)) {
                $order->shippingAddress->save();
                $order->shipping_address_id = $order->shippingAddress->id;
            }
            if ($order->exists) {
                $itemIds = $order->items->pluck('id')->toArray();
                OrderItem::where('order_id', $order->id)->whereNotIn('id', $itemIds)
                    ->update(['status' => OrderItem::STATUS_CANCELLED]);
                OrderItemDiscount::whereIn('order_item_id', $itemIds)->delete();
                OrderItemTax::whereIn('order_item_id', $itemIds)->delete();
            }
            $order->save();
            $updatableFields = ['quantity', 'subtotal', 'tax', 'discount', 'total', 'status'];
            OrderItem::upsert($order->items->map->getAttributes()->toArray(), [], $updatableFields);
            OrderItemTax::insert($taxes->toArray());
            if ($discounts->isNotEmpty()) {
                OrderItemDiscount::insert($discounts->toArray());
            }
            $this->deductPayments($order);
            OrderPayment::insert($order->payments->whereNull('id')->toArray());
            OrderPayment::upsert($order->payments->whereNotNull('id')->toArray(), [], ['status']);
            if (!$isUpdated) {
                OrderMeta::insert($order->meta->toArray());
            }
            $this->modifyInventory($order);
        });
        $order->unsetRelations();
        $this->fireEvents($order, $isUpdated);
        $order->refresh();
        $order->load('coupon', 'payments', 'shippingAddress', 'items.product.brand', 'items.product.category');
    }

    private function fireEvents(Order $order, bool $updated)
    {
        if ($order->status == Order::STATUS_FULFILLED) {
            dispatch(new PointsEarnJob($order));
            dispatch(new ReversePointsJob($order));

            /* This will push order message to SQS Queue to be processed on promenade-web */
//            $sqsService = new SqsService();
//            $order->loadMissing('store','items.product.vendors',
//                'items.inventoryTransaction.inventory', 'items.discounts', 'items.taxes');
//            $sqsService->dispatchJobWithData($order->toArray(), 'pos_order', 'sync_order');
        }
        if ($order->wasChanged('status') && $order->status == Order::STATUS_CANCELLED) {
            dispatch(new RefundPaymentsJob($order));
            event(new OrderCancelled($order));
        } else if ($updated) {
            event(new OrderUpdated($order));
        } else {
            event(new OrderCreated($order));
        }
    }

    private function deductPayments(Order $order)
    {
        $filter = fn ($payment) => $payment->method == OrderPayment::METHOD_POINTS
            && $payment->status == OrderPayment::STATUS_PENDING;
        $pointsPayment = $order->payments->filter($filter)->first();
        if (!empty($pointsPayment)) {
            $pointsService = new PointsService();
            $pointDto = new PointDto();
            $pointDto->customerId = $order->customer_id;
            $pointDto->points = PointsCalculator::fromValue($pointsPayment->value);
            $pointDto->source = $order;
            $pointDto->category = LoyaltyPoint::CATEGORY_PAYMENT;
            $pointsService->debit($pointDto);
            $pointsPayment->status = OrderPayment::STATUS_COMPLETED;
        }
    }

    private function modifyInventory(Order $order)
    {
        if ($order->status == Order::STATUS_FULFILLED) {
            foreach ($order->items as $item) {
                $itemService = new OrderItemService();
                $itemService->modifyInventory($item, $order->store_id);
            }
        }
    }

    public function receivedPayment(string $orderId, int $amount)
    {
        //This can be improved to support partial+multiple onlne payments
        OrderPayment::where('order_id', $orderId)->where('value', $amount)
            ->where('method', OrderPayment::METHOD_ONLINE)
            ->where('status', OrderPayment::STATUS_PENDING)
            ->update(['status' => OrderPayment::STATUS_COMPLETED]);
        Order::where('id', $orderId)->where('status', Order::STATUS_PENDING_PAYMENT)
            ->update(['status' => Order::STATUS_PENDING]);
    }

    public function createPreorder(Preorder $preorder, PaymentsDto $paymentsDto, OrderMetaDto $orderMetaDto): Order
    {
        $cartService = new PreorderService();
        $cartService->build($preorder);

        $order = PreorderMapper::get($preorder, $paymentsDto, $orderMetaDto);
        $this->persist($order);
        $cartService->destroy($preorder, $order);
        return $order;
    }
}
