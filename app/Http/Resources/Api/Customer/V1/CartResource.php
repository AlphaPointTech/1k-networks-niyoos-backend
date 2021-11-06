<?php

namespace App\Http\Resources\Api\Customer\V1;

use stdClass;
use App\Models\Cart;
use App\Services\CoinMaster\PointsCalculator;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Customer\V1\CouponResource;
use App\Http\Resources\Api\Customer\V1\CustomerAddressResource;
use \NumberFormatter;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $savings = $this->discount;
//        $fmt = new NumberFormatter('en_IN', NumberFormatter::CURRENCY);
//        $savings = $fmt->formatCurrency($this->discount, 'INR');
        $message = empty($this->discount) ? null : "Your total savings are $savings";
        return [
            'id' => $this->id,
            'subtotal' => $this->subtotal,
            'shipping' => 0,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'rounded' => $this->rounded,
            'total' => $this->total,
            'error' => $this->error,
            'message' => $message,
            'items' => CartItemResource::collection($this->mapped_items),
            'offer_items' => CartItemResource::collection($this->offer_items),
            'coupon' => new CouponResource($this->coupon),
            'shipping_mode' => empty($this->shipping_address_id) ? Cart::SHIPPING_MODE_PICKUP : Cart::SHIPPING_MODE_DELIVERY,
            'shipping_address' => new CustomerAddressResource($this->shippingAddress),
            'deliverable' => $this->store->isDeliveryEnabled(),
            'valid' => $this->valid,
            'hash' => $this->hash,
            'payment_methods' => $this->getPaymentMethods()
        ];
    }

    private function getPaymentMethods()
    {
        /* TODO:: Future Payment structure
        $paymentMethods = collect([]);
        $paymentMethods->push([
           'method' => 'cash',
           'label' => 'Cash Payment',
            'amount' => 100
        ]);
        $paymentMethods->push([
            'method' => 'online',
            'label' => 'Credit/Debit Card, Netbanking',
            'amount' => 100
        ]);

        $paymentMethods->push([
            'method' => 'online',
            'label' => '10% Advance',
            'amount' => 10
        ]);
        */

        $paymentMethods = [
            'cash' => new stdClass(),
            'online' => new stdClass()
        ];
        $totalPoints = PointsCalculator::total($this->customer_id);
        if ($totalPoints > 0) {
            $reedemable = PointsCalculator::redeemable($totalPoints, $this->total);
            $paymentMethods['points'] = [
                'total' => $totalPoints,
                'redeemable' => $reedemable,
                'amount' => PointsCalculator::value($reedemable),
            ];
        }
        return $paymentMethods;
    }
}
