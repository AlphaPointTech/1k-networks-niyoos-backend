<?php

namespace App\Http\Resources\Api\V1\Order;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\ProductResource;

class OrderItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $this->product->loadMissing('brand', 'category', 'tags');

        return [
            'id' => $this->id,
            'product' => ProductResource::make($this->product)
                ->hide(['fast_sale', 'fast_tags', 'is_deleted', 'stock']),
            'mrp' => (float) $this->mrp,
            'price' => (float) $this->price,
            'quantity' => (float) $this->quantity,
            'subtotal' => (float) $this->subtotal,
            'tax' => (float) $this->tax,
            'discount' => (float) $this->discount,
            'total' => (float) $this->total,
            'discounts' => OrderItemDiscountResource::collection($this->discounts),
            'taxes' => OrderItemTaxResource::collection($this->taxes),
            'type' => $this->type,
            'status' => $this->status,
            'source' => $this->platform,
            'parent_item' => new OrderItemResource($this->parentItem)
        ];
    }
}
