<?php

namespace App\Services\FluidOrder;

use App\Models\OrderMeta;
use App\Models\Preorder;
use App\Models\PreorderItem;
use App\Models\Order;
use App\Services\FluidOrder\Dtos\OrderMetaDto;
use Ramsey\Uuid\Uuid;
use App\Models\OrderItem;
use App\Models\OrderItemDiscount;
use App\Models\OrderItemTax;
use App\Models\OrderPayment;
use App\Services\FluidOrder\Dtos\PaymentsDto;
use Carbon\Carbon;

class PreorderMapper
{
    public static function get(Preorder $preorder, PaymentsDto $paymentsDto,  OrderMetaDto $orderMetaDto): Order
    {
        $order = new Order();
        $order->id = Uuid::uuid4();
        $milliseconds = round(microtime(true) * 1000);
        $order->ref_id = 'O1KM-' . $preorder->store_id . '-' . $milliseconds;
        $order->store_id = $preorder->store_id;
        $order->subtotal = $preorder->subtotal;
        $order->discount = 0;
        $order->tax = $preorder->tax;
        $order->rounded = $preorder->rounded;
        $order->total = $preorder->total;
        $order->platform = Order::PLATFORM_CUSTOMER;
        $order->ordered_at = Carbon::now();
        $order->status = Order::STATUS_HOLD;
        $order->customer()->associate($preorder->customer);
        // self::setAddress($order, $preorder->shippingAddress);
        self::setItems($order, $preorder);
        self::setPayments($order, $paymentsDto);
        self::setMetaInfo($order, $orderMetaDto);
        return $order;
    }

    private static function setItems(Order $order, Preorder $preorder)
    {
        $order->setRelation('items', collect([]));
        foreach ($preorder->items as $item) {
            $orderItem = self::getItem($order, $item);
            $order->items->push($orderItem);
        }
    }

    private static function getItem(Order $order, PreorderItem $item)
    {
        $orderItem = new OrderItem();
        $orderItem->id = Uuid::uuid4();
        $orderItem->order_id = $order->id;
        $orderItem->product()->associate($item->product);
        $orderItem->mrp = $item->mrp;
        $orderItem->price = $item->price;
        $orderItem->original_price = $item->product->price;
        $orderItem->uom = $item->product->uom;
        $orderItem->quantity = $item->quantity;
        $orderItem->subtotal = $item->subtotal;
        $orderItem->discount = 0;
        $orderItem->tax = $item->tax;
        $orderItem->total = $item->total;
        $orderItem->status = OrderItem::STATUS_HOLD;
        $orderItem->type = OrderItem::TYPE_RETAIL;
        $orderItem->platform = OrderItem::PLATFORM_CUSTOMER;
        self::setOrderItemTaxes($orderItem);
        return $orderItem;
    }


    private static function setOrderItemTaxes(OrderItem $item)
    {
        $taxPercentage = $item->product->taxGroup->taxes->reduce(fn ($sum, $tax) => $sum + $tax->percentage, 0);
        $taxPerUnit = $item->product->taxGroup->taxes->reduce(fn ($sum, $tax) => $sum + $tax->flat, 0);
        $totalWithoutTax = ($item->total - $taxPerUnit * $item->quantity) / (1 + ($taxPercentage / 100));
        $item->setRelation('taxes', collect([]));
        foreach ($item->product->taxGroup->taxes as $tax) {
            $value = ($tax->flat * $item->quantity) + ($tax->percentage * $totalWithoutTax / 100);
            $itemTax = new OrderItemTax();
            $itemTax->order_item_id = $item->id;
            $itemTax->name = $tax->name;
            $itemTax->percentage = $tax->percentage;
            $itemTax->flat = $tax->flat;
            $itemTax->value = $value;
            $item->taxes->push($itemTax);
        }
    }

    private static function setPayments(Order $order, PaymentsDto $paymentsDto)
    {
        $order->setRelation('payments', collect([]));
        self::pushPayment($order, OrderPayment::METHOD_POINTS, $paymentsDto->{OrderPayment::METHOD_POINTS});
        self::pushPayment($order, OrderPayment::METHOD_ONLINE, $paymentsDto->{OrderPayment::METHOD_ONLINE});
        self::pushPayment($order, OrderPayment::METHOD_CASH, $paymentsDto->{OrderPayment::METHOD_CASH});
         if ($order->payments->where('method', OrderPayment::METHOD_ONLINE)->isNotEmpty()) {
             $order->status = Order::STATUS_PENDING_PAYMENT;
         }
    }

    private static function pushPayment(Order $order, string $method, string $amount)
    {
        if ($amount > 0) {
            $orderPayment = new OrderPayment();
            $orderPayment->order_id = $order->id;
            $orderPayment->method = $method;
            $orderPayment->value = $amount;
            $orderPayment->status = OrderPayment::STATUS_PENDING;
            $order->payments->push($orderPayment);
        }
    }

    private static function setMetaInfo(Order $order, OrderMetaDto $orderMetaDto)
    {
        $orderMeta = new OrderMeta();
        $order->setRelation('meta', $orderMeta);
        $orderMeta->order_id = $order->id;
        $orderMeta->device_id = $orderMetaDto->deviceId;
        $orderMeta->latitude = $orderMetaDto->latitude;
        $orderMeta->longitude = $orderMetaDto->longitude;
    }
}
