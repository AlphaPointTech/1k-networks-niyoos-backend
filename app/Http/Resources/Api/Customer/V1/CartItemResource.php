<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Customer\V1\ProductResource;
use App\Models\CartItem;

class CartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'mrp' => $this->mrp,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'total' => $this->total,
            'error' => $this->error,
            // 'message' => $this->source == CartItem::SOURCE_OFFER ? "Offer Item" : null,
            'message' => null,
            'product' => new ProductResource($this->product),
            'offer_items' => empty($this->offer_items) ? [] : CartItemResource::collection($this->offer_items),
        ];
    }
}
