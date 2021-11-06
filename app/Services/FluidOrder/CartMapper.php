<?php

namespace App\Services\FluidOrder;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use Ramsey\Uuid\Uuid;
use App\Models\OrderAddress;
use App\Models\CustomerAddress;
use App\Models\OrderItem;
use App\Models\OrderItemDiscount;
use App\Models\OrderItemTax;
use App\Models\OrderPayment;
use App\Models\OrderMeta;
use App\Services\FluidOrder\Dtos\PaymentsDto;
use App\Services\FluidOrder\Dtos\OrderMetaDto;
use Carbon\Carbon;

class CartMapper
{
    public static function get(Cart $cart, PaymentsDto $paymentsDto, OrderMetaDto $orderMetaDto): Order
    {
        $order = new Order();
        $order->id = Uuid::uuid4();
        $milliseconds = round(microtime(true) * 1000);
        $order->ref_id = 'O1K-' . $cart->store_id . '-' . $milliseconds;
        $order->store_id = $cart->store_id;
        $order->subtotal = $cart->subtotal;
        $order->discount = $cart->discount;
        $order->tax = $cart->tax;
        $order->rounded = $cart->rounded;
        $order->total = $cart->total;
        $order->coupon_id = $cart->coupon_id;
        $order->platform = Order::PLATFORM_CUSTOMER;
        $order->ordered_at = Carbon::now();
        $order->status = Order::STATUS_PENDING;
        $order->customer()->associate($cart->customer);
        self::setAddress($order, $cart->shippingAddress);
        self::setItems($order, $cart);
        self::setPayments($order, $paymentsDto);
        self::setMetaInfo($order, $orderMetaDto);
        return $order;
    }

    private static function setAddress(Order $order, ?CustomerAddress $address)
    {
        if (!empty($address)) {
            $orderAddress = new OrderAddress();
            $orderAddress->title = $address->title;
            $orderAddress->address = $address->address;
            $orderAddress->landmark = $address->landmark;
            $orderAddress->city_id = $address->city_id;
            $orderAddress->pincode = $address->pincode;
            $orderAddress->latitude = $address->latitude;
            $orderAddress->longitude = $address->longitude;
            $order->shippingAddress()->associate($orderAddress);
        }
    }

    private static function setItems(Order $order, Cart $cart)
    {
        $order->setRelation('items', collect([]));
        foreach ($cart->items->where('source', OrderItem::SOURCE_MANUAL) as $item) {
            $orderItem = self::getItem($order, $item);
            $order->items->push($orderItem);
        }
        foreach ($cart->items->where('source', OrderItem::SOURCE_OFFER) as $item) {
            $orderItem = self::getItem($order, $item);
            $parentCartItem = $cart->items->where('id', $item->parent_id)->first();
            if (!empty($parentCartItem)) {
                $filter = fn ($itm) => $itm->product_id == $parentCartItem->product_id
                    && $itm->source == OrderItem::SOURCE_MANUAL;
                $parentItem = $order->items->filter($filter)->first();
                $orderItem->parent_id = $parentItem->id;
            }
            $order->items->push($orderItem);
        }
    }

    private static function getItem(Order $order, CartItem $item)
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
        $orderItem->discount = $item->discount;
        $orderItem->tax = $item->tax;
        $orderItem->total = $item->total;
        $orderItem->status = OrderItem::STATUS_PENDING;
        $orderItem->type = OrderItem::TYPE_RETAIL;
        $orderItem->source = $item->source;
        $orderItem->parent_id = null;
        $orderItem->platform = OrderItem::PLATFORM_CUSTOMER;
        self::setOrderItemDiscounts($orderItem, $item);
        self::setOrderItemTaxes($orderItem);
        return $orderItem;
    }

    private static function setOrderItemDiscounts(OrderItem $orderItem, CartItem $cartItem)
    {
        $orderItem->setRelation('discounts', collect([]));
        foreach ($cartItem->discounts as $discount) {
            $orderItemDiscount = new OrderItemDiscount();
            $orderItemDiscount->order_item_id = $orderItem->id;
            $orderItemDiscount->rule_id = $discount->rule_id;
            $orderItemDiscount->value = $discount->value;
            $orderItem->discounts->push($orderItemDiscount);
        }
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
