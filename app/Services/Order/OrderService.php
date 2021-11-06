<?php
namespace App\Services\Order;

use Illuminate\Http\Request;
use App\Services\Service;
use App\Exceptions\ServiceException;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderAddress;
use App\Models\OrderPayment;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Events\OrderCreated;
use App\Events\OrderUpdated;
use App\Events\OrderCancelled;
use App\Jobs\Order\RefundPaymentsJob;
use Illuminate\Support\Facades\DB;
use App\Services\Order\OrderItemService;
use App\Services\Order\OrderPaymentService;
use App\Services\Order\CartToOrderService;

class OrderService extends Service
{
    use OrderItemService, CartToOrderService, OrderPaymentService;

    private $payloadItems;
    private $payloadPayments;
    private $payloadCustomer;

    private function init(array $payload): void
    {
        $this->payloadItems = $payload['items'];
        $this->payloadPayments = $payload['payments'];
        $this->payloadCustomer = $payload['customer'] ?? null;
    }

    public function processOrder(array $payload): Order
    {
        $this->init($payload);
        $order = Order::find($payload['id']);
        if(empty($order)) {
            $order = $this->create($payload);
        }
        elseif($order->canUpdate()) {
            $order = $this->update($order, $payload);
            //TODO:: Loyalty Points Calculation. Handle Separately.
            event(new OrderCreated($order));
        }

        return $order;
    }

    private function create(array $payload): Order
    {
        $order = DB::transaction(function() use($payload){
            $order = new Order();
            $order = $this->processOrderData($order, $payload);
            $order->createdBy()->associate($payload['user']);
            $this->assignCustomerToOrder($order);
            if(!empty($payload['shipping_address'])) {
                $shippingAdress = $this->createShippingAddress($payload['shipping_address']);
                $order->shippingAddress()->associate($shippingAdress);
            }
            $order->save();

            //Order Items
            foreach($this->payloadItems as $item)
            {
                $this->createItem($order, $item);
            }

            //Payments
            foreach($this->payloadPayments as $payment) {
                $this->addPaymentToOrder($order, $payment);
            }

            return $order;
        });

        event(new OrderCreated($order));
        return $order;
    }

    private function update(Order $order, array $payload): Order
    {
        $updatedOrder = DB::transaction(function() use($order, $payload){
            if($payload['status'] == Order::STATUS_CANCELLED) {
                return $this->cancel($order, true);
            }

            //payload status - confirmed, fullfilled => process order & item changes, move to confirmed
            $order = $this->processOrderData($order, $payload);
            $order->save();
            $order->loadMissing('items');
            foreach($this->payloadItems as $payloadItem)
            {
                $orderItem = $order->items->where('id', $payloadItem['id'])->first();
                if(!empty($orderItem)) {
                    $this->updateItem($order, $orderItem, $payloadItem);
                } else {
                    $this->createItem($order, $payloadItem);
                }
            }

            //add payments for no online payments, otherwise sync payments in case of refunds
            if($payload['status'] == OrderItem::STATUS_FULFILLED) {
                foreach($this->payloadPayments as $payment) {
                    $this->addPaymentToOrder($order, $payment);
                }
            }
            return $order;
        });

        event(new OrderUpdated($updatedOrder));
        return $updatedOrder;
    }

    public function cancel(Order $order, $force = false): Order
    {
        if(!$force) {
            if(!$order->canCancel()) {
                throw new ServiceException("Cannot cancel order");
            }
        }

        $order = DB::transaction(function() use($order){
            $order->status = Order::STATUS_CANCELLED;
            $order->save();
            $order->loadMissing('items');
            foreach($order->items as $item) {
                $item->status = OrderItem::STATUS_CANCELLED;
                $item->save();
            }
            dispatch(new RefundPaymentsJob($order));
            event(new OrderCancelled($order));
            return $order;
        });

        return $order;
    }

    private function getCustomer(): Customer
    {
        //TODO: remove chain_id harcoding, add centralize logic to customer service
        $customer = Customer::firstOrNew(
            ['mobile' => $this->payloadCustomer['mobile'], 'chain_id' => 1]
        );

        if(!$customer->exists) {
            $customer->id =  $this->payloadCustomer['id'];
            $customer->chain_id =  1;
            $customer->first_name =  $this->payloadCustomer['first_name'];
            $customer->last_name =  $this->payloadCustomer['last_name'] ?? null;
            $customer->gender =  $this->payloadCustomer['gender'] ?? null;
            $customer->age =  $this->payloadCustomer['age'] ?? null;
            $customer->save();
        }

        return $customer;
    }

    private function processOrderData(Order $order, array $data): Order
    {
        $order->id = $data['id'];
        $order->ref_id = $data['ref_id'];
        $order->receipt_number = $data['receipt_number'];
        $order->invoice_number = $data['invoice_number'];
        $order->store_id = $data['store_id'];
        $order->subtotal = $data['subtotal'];
        $order->tax = $data['tax'];
        $order->discount = $data['discount'];
        $order->rounded = $data['rounded'];
        $order->total = $data['total'];
        //TODO: remove later, added default status to support older versions, remove later
        $order->status = $data['status'] ?? Order::STATUS_FULFILLED;
        $order->note = $data['note'];
        $order->ordered_at = !empty($data['created_at']) ? date("Y-m-d H:i:s", $data['created_at']) : Carbon::now();
        $order->platform = $order->platform ?? $data['platform'];
        if(!empty($data['invoice_number'])){
            // Condition to support older versions of POS where invoiced_at field is missing to be removed later
            $order->invoiced_at = !empty($data['invoiced_at']) ? date("Y-m-d H:i:s", $data['invoiced_at']) : date("Y-m-d H:i:s", $data['created_at']);
        }
        $order->delivery_mode = $data['delivery_mode'] ?? Order::DELIVERY_MODE_PICKUP;

        return $order;
    }

    private function assignCustomerToOrder(Order &$order): void
    {
        if(!empty($this->payloadCustomer)) {
            $customer = $this->getCustomer();
            $order->customer()->associate($customer);
            $customer->stores()->sync($order->store_id);
        }
    }

    private function createShippingAddress(CustomerAddress $shippingAddress): OrderAddress
    {
        $orderAddress = new OrderAddress();
        $orderAddress->title = $shippingAddress->title;
        $orderAddress->address = $shippingAddress->address;
        $orderAddress->landmark = $shippingAddress->landmark;
        $orderAddress->city_id = $shippingAddress->city_id;
        $orderAddress->pincode = $shippingAddress->pincode;
        $orderAddress->latitude = $shippingAddress->latitude;
        $orderAddress->longitude = $shippingAddress->longitude;
        $orderAddress->save();

        return $orderAddress;
    }
}
