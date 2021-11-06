<?php

namespace App\Http\Resources\Api\V1\Order;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\Customer\CustomerResource;
use App\Models\Order;
use App\Models\OrderPayment;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $completedPayments = $this->payments->where('status', OrderPayment::STATUS_COMPLETED);
        return [
            'id' => $this->id,
            'ref_id' => $this->ref_id,
            'receipt_number' => (int) $this->receipt_number,
            'invoice_number' => $this->invoice_number,
            'gstin' => $this->gstin,
            'shipping_address' => new OrderAddressResource($this->shippingAddress),
            'items' => OrderItemResource::collection($this->nonCancelledItems),
            'modified_items' => OrderItemResource::collection($this->modifiedItems),
            'payments' => OrderPaymentResource::collection($completedPayments),
            'customer' => new CustomerResource($this->customer),
            'subtotal' => (float) $this->subtotal,
            'tax' => (float) $this->tax,
            'discount' => (float) $this->discount,
            'rounded' => (float) $this->rounded,
            'total' => (float) $this->total,
            'balance' => (float) $this->total - $completedPayments->sum('value'),
            'delivery_mode' => $this->shipping_mode,
            'note' => $this->note,
            'status' => $this->status,
            'created_at' => strtotime($this->ordered_at),
            'invoiced_at' => $this->invoiced_at ? strtotime($this->invoiced_at) : null,
            'source' => $this->platform,
            'platform' => $this->platform,
            'mallOrder' => (bool) $this->isMallOrder(),
        ];
    }
}
