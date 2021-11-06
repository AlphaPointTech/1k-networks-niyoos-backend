<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Customer\V1\CustomerAddressResource;
use App\Http\Resources\Api\Customer\V1\StoreResource;
use App\Http\Resources\Api\Customer\V1\OrderItemResource;
use App\Models\LoyaltyPoint;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Services\CoinMaster\PointsCalculator;

class OrderResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @param  \Illuminate\Http\Request $request
	 * @return array
	 */
	public function toArray($request)
	{
		$this->loadMissing('coupon.rule');
		return [
			'id' => $this->ref_id,
			'store' => new StoreResource($this->store),
			'points' => $this->getPoints(),
			'items' => OrderItemResource::collection($this->items),
			'subtotal' => $this->subtotal,
			'shipping' => 0,
			'discount' => $this->discount,
			'tax' => $this->tax,
			'total' => $this->total,
			'shipping_mode' => empty($this->shipping_address_id) ? Order::SHIPPING_MODE_PICKUP : Order::SHIPPING_MODE_DELIVERY,
			'shipping_address' => new CustomerAddressResource($this->shippingAddress),
			'coupon' => new CouponResource($this->coupon),
			'payments' => $this->getPayments(),
			'balance' => $this->total - $this->payments->where('status', OrderPayment::STATUS_COMPLETED)->sum('value'),
			'status' => $this->status,
			'cancellable' => (bool) $this->canCancel(),
			'cancellation_reason' => $this->cancellation_reason,
			'created_at' => $this->created_at,
			'color_map' => $this->color(),
			'platform' => $this->platform == Order::PLATFORM_POS ? "In-Store" : "App"
		];
	}

	private function getPayments()
	{
		$payments = [];
		foreach ($this->payments as $payment) {
			if ($payment->status == OrderPayment::STATUS_COMPLETED) {
				$payments[$payment->method] = $payment->value;
			}
		}
		return $payments;
	}

	private function getPoints()
	{
		$points = ['earned' => 0, 'redeemed' => 0];
		$points['redeemed'] = $this->points->where('category', LoyaltyPoint::CATEGORY_PAYMENT)->sum('points');
		if ($this->status == Order::STATUS_FULFILLED) {
			$points['earned'] = $this->points->where('category', LoyaltyPoint::CATEGORY_EARN)->sum('points');
		} else if ($this->status != Order::STATUS_CANCELLED) {
			$points['earned'] = PointsCalculator::earning($this->total, $this->platform);
		}
		return $points;
	}

	private function color()
	{
		return [
			'hold' => '#9B59B6',
			'pending_payment' => '#9B59B6',
			'pending' => '#9B59B6',
			'confirmed' => '#1ABC9C',
			'dispatched' => '#2980B9',
			'fulfilled' => '#00C6AE',
			'cancelled' => '#FF9F1C',
		];
	}
}
