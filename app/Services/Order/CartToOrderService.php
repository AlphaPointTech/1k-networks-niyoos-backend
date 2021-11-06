<?php
namespace App\Services\Order;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exceptions\ServiceException;
use Ramsey\Uuid\Uuid;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Services\Cart\CartService;
use Carbon\Carbon;
use App\Helpers\RewardPointsHelper;

trait CartToOrderService
{
    public function createFromCart(Cart $cart, $request): Order
    {
        $order = DB::transaction(function () use ($request, $cart) {
            $cartService = new CartService();
            $cartService->setCart($cart);
    				$cart = $cartService->checkout($request);

            $data = $this->transformCartData($cart);
            $data['payments'] = [];
            if (!empty($cart->loyalty_points)) {
                $data['payments'][] = ['method' => OrderPayment::METHOD_LOYALTY,
                                       'value' => RewardPointsHelper::getValueFromRewardPoints($cart->loyalty_points),
                                       'points' => $cart->loyalty_points];
            }
            $data['customer'] = [
                'mobile' => $cart->customer->mobile
            ];
            $data['items'] = $this->transformItems($cart->items);
            $order = $this->processOrder($data);
            $cart->order()->associate($order);
            $cart->save();
            return $order;
        });
        return $order;
    }

    private function transformCartData(Cart $cart): array
    {
        $data = [];
        $data['id'] = Uuid::uuid4();
        $data['ref_id'] = 'O1K-'.$cart->store_id.'-'.time().rand(0, 9);
        $data['store_id'] = $cart->store_id;
        $data['status'] = ($cart->payment_method == 1) ? Order::STATUS_PENDING_PAYMENT : OrderItem::STATUS_PENDING;
        $data['delivery_mode'] = !empty($cart->delivery_mode) ? Order::DELIVERY_MODE_DELIVERY : Order::DELIVERY_MODE_PICKUP;
        $data['shipping_address'] = $cart->shippingAddress;
        $data['subtotal'] = $cart->subtotal;
        $data['discount'] = $cart->discount;
        $data['tax'] = $cart->tax;
        $data['total'] = round($cart->total);
        $data['rounded'] = $cart->total - $data['total'];
        $data['coupon_id'] = $cart->coupon_id;
        $data['user'] = NULL;
        $data['note'] = NULL;
        $data['receipt_number'] = null;
        $data['invoice_number'] = null;
        $data['platform'] = Order::PLATFORM_CUSTOMER;

        return $data;
    }


    private function transformItems($cartItems): array
    {
        $cartItems->loadMissing('rule');
        $items = [];
        $i = 0;
        foreach($cartItems as $item) {
            $items[$i]['id'] = Uuid::uuid4();
            $items[$i]['source'] = OrderItem::PLATFORM_CUSTOMER;
            $items[$i]['mrp'] = $item->mrp;
            $items[$i]['price'] = $item->price;
            $items[$i]['product']['id'] = $item->product_id;
            $items[$i]['product']['uom'] = $item->product->uom;
	          $items[$i]['product']['price'] = $item->price;
            $items[$i]['tax'] = $item->tax;
            $items[$i]['discount'] = $item->discount;
            $items[$i]['subtotal'] = $item->subtotal;
            $items[$i]['total'] = $item->total;
            $items[$i]['quantity'] = $item->quantity;
            $items[$i]['status'] = OrderItem::STATUS_PENDING;
            $items[$i]['taxes'] = $this->transformItemTaxes($item);
            $items[$i]['discounts'] = $this->transformItemDiscounts($item);
            $i++;
        }

        return $items;
    }

    private function transformItemTaxes(CartItem $item): array
    {
        //TODO:: process item taxes, will be processed at POS end for now, so returning empty array
        return [];
    }

    private function transformItemDiscounts(CartItem $item): array
    {
        $rules = $item->rules;
        $discounts = null;
        if(!empty($rules))
        {
            $discounts = array();
            $count = 0;
            foreach($rules as $rule)
            {
                $discounts[$count]['discount'] = $rule->pivot->discount;
                $discounts[$count]['rule'] = $rule;
                $count++;
            }
        }

        return $discounts;
    }

    private function transformItemDiscountRules($rule)
    {
        if(!empty($rule) && $rule->count()) {
            return [
                'rule_id' => $rule->rule_id,
                'discount' => $rule->discount
            ];
        }

        return null;
    }

    public function updatePaymentInformation($orderId, $amount)
    {
        $order = Order::find($orderId);
        $order->status = Order::STATUS_PENDING;
        $order->save();
        $payment = array(
            'method' => OrderPayment::METHOD_ONLINE,
            'value' => ($amount / 100)
        );
        $this->addPaymentToOrder($order, $payment);
    }
}
