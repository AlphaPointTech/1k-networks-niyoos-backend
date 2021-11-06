<?php

namespace App\Services\FluidOrder;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemTax;
use App\Models\OrderPayment;
use App\Models\OrderItemDiscount;
use App\Models\PosUser;
use Illuminate\Support\Collection;

class PosMapper
{
    public static function get(array $data, ?Order $order, PosUser $posUser): Order
    {
        $order = $order ?? new Order();
        if (!$order->exists) {
            $order->id = $data['id'];
            $order->ref_id = $data['ref_id'];
            $order->platform = Order::PLATFORM_POS;
            $order->ordered_at = date("Y-m-d H:i:s", $data['created_at']);
            $order->store_id = $data['store_id'];
            $order->createdBy()->associate($posUser);
            $order->coupon_id = $data['coupon']['id'] ?? null;
        }
        $order->receipt_number = $data['receipt_number'];
        $order->invoice_number = $data['invoice_number'];
        $order->gstin = $data['gstin'] ?? null;
        $order->subtotal = $data['subtotal'];
        $order->discount = $data['discount'];
        $order->tax = $data['tax'];
        $order->rounded = $data['rounded'];
        $order->total = $data['total'];
        $order->status = $data['status'];
        $order->invoiced_At = date("Y-m-d H:i:s", $data['invoiced_at']);
        $order->note = $data['note'];
        self::setItems($order, $data);
        self::setPayments($order, $data['payments']);
        return $order;
    }

    private static function setItems(Order $order, array $posOrder)
    {
        $orderItems = $order->items ?? collect([]);
        $order->setRelation('items', collect([]));
        foreach ($posOrder['items'] as $data) {
            $matchedItem = self::getMatchedItem($orderItems, $data);
            $orderItem = new OrderItem();
            $orderItem->id = $data['id'];
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $data['product']['id'];
            $orderItem->mrp = $data['mrp'];
            $orderItem->price = $data['price'];
            $orderItem->original_price = $matchedItem->original_price ?? null;
            if (empty($matchedItem)) {
                $orderItem->original_price = self::getOriginalPrice($posOrder, $data);
            }
            $orderItem->uom = $data['product']['uom'];
            $orderItem->quantity = $data['quantity'];
            $orderItem->subtotal = $data['subtotal'];
            $orderItem->discount = $data['discount'];
            $orderItem->tax = $data['tax'];
            $orderItem->total = $data['total'];
            $orderItem->status = $data['status'];
            $orderItem->source = OrderItem::SOURCE_MANUAL;
            $orderItem->parent_id = $data['parent_item']['id'] ?? null;
            $orderItem->platform = $matchedItem->platform ?? OrderItem::PLATFORM_POS;
            $orderItem->type =  $matchedItem->type ?? $data['type'] ?? OrderItem::TYPE_RETAIL;
            self::setOrderItemDiscounts($orderItem, $data);
            self::setOrderItemTaxes($orderItem, $data);
            $order->items->push($orderItem);
        }
    }

    private static function getMatchedItem(Collection $orderItems, array $posItem)
    {
        $orderItem = $orderItems->where('id', $posItem['id'])->first();
        return $orderItem;
    }

    private static function getOriginalPrice(array $posOrder, array $posItem)
    {
        $price = $posItem['product']['price'];
        $prices = $posItem['product']['prices'] ?? [];
        $createdAt = $posOrder['created_at'];
        $quantity = $posItem['quantity'];
        $itemType = $posItem['type'] ?? OrderItem::TYPE_RETAIL;

        if ($itemType == OrderItem::TYPE_WHOLESALE) {
            $price = array_filter($prices, function ($priceObj) use ($quantity, $createdAt) {
                return $priceObj['type'] == OrderItem::TYPE_WHOLESALE
                    && $priceObj['min_quantity'] <= $quantity && $quantity <= $priceObj['max_quantity']
                    && (empty($priceObj['valid_till']) || $createdAt <= $priceObj['valid_till']);
            })[0]['value'] ?? $price;
        } else {
            $price = array_filter($prices, function ($priceObj) use ($quantity, $createdAt) {
                return $priceObj['type'] == OrderItem::TYPE_RETAIL
                    && $priceObj['min_quantity'] <= $quantity && $quantity <= $priceObj['max_quantity']
                    && (empty($priceObj['valid_till']) || $createdAt <= $priceObj['valid_till']);
            })[0]['value'] ?? $price;
        }

        return $price;
    }

    private static function setOrderItemDiscounts(OrderItem $orderItem, array $posItem)
    {
        $orderItem->setRelation('discounts', collect([]));
        foreach ($posItem['discounts'] as $discount) {
            $orderItemDiscount = new OrderItemDiscount();
            $orderItemDiscount->order_item_id = $orderItem->id;
            $orderItemDiscount->rule_id = $discount['rule']['id'] ?? null;
            $orderItemDiscount->value = $discount['discount'];
            $orderItem->discounts->push($orderItemDiscount);
        }
    }

    private static function setOrderItemTaxes(OrderItem $orderItem, array $posItem)
    {
        $orderItem->setRelation('taxes', collect([]));
        foreach ($posItem['taxes'] as $tax) {
            $orderItemTax = new OrderItemTax();
            $orderItemTax->order_item_id = $orderItem->id;
            $orderItemTax->name = $tax['name'];
            $orderItemTax->percentage = $tax['percentage'];
            $orderItemTax->flat = $tax['flat'] ?? 0;
            $orderItemTax->value = $tax['value'] ?? self::getTaxValue($posItem, $tax);
            $orderItem->taxes->push($orderItemTax);
        }
    }

    private static function getTaxValue(array $posItem, array $tax)
    {
        //TODO: Temp Hack for incorrect tax value
        $postTaxes = collect($posItem['product']['taxes']);
        $taxPercentage = $postTaxes->reduce(fn ($sum, $tax) => $sum + $tax['percentage'], 0);
        $taxPerUnit = $postTaxes->reduce(fn ($sum, $tax) => $sum + ($tax['flat'] ?? 0), 0);
        $totalWithoutTax = ($posItem['total'] - $taxPerUnit * $posItem['quantity']) / (1 + ($taxPercentage / 100));
        $value = (($tax['flat'] ?? 0) * $posItem['quantity']) + ($tax['percentage'] * $totalWithoutTax / 100);
        return $value;
    }

    private static function setPayments(Order $order, array $posPayments)
    {
        if ($order->status != Order::STATUS_FULFILLED) {
            return;
        }
        $order->setRelation('payments', $order->payments ?? collect([]));
        $order->payments->each(function ($payment) {
            if ($payment->status != OrderPayment::STATUS_COMPLETED) {
                $payment->status = OrderPayment::STATUS_CANCELLED;
            }
        });
        foreach ($posPayments as $posPayment) {
            $filter = fn ($payment) => $payment->method == $posPayment['method']
                && $payment->value = $posPayment['value'];
            $orderPayment = $order->payments->filter($filter)->first();
            if (empty($orderPayment)) {
                $orderPayment = new OrderPayment();
                $orderPayment->order_id = $order->id;
                $orderPayment->method = $posPayment['method'];
                $orderPayment->value = $posPayment['value'];
                $order->payments->push($orderPayment);
            }
            $orderPayment->status = OrderPayment::STATUS_COMPLETED;
        }
    }
}
