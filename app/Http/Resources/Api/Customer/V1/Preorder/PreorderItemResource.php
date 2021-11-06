<?php

namespace App\Http\Resources\Api\Customer\V1\Preorder;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Customer\V1\ProductResource;

class PreorderItemResource extends JsonResource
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
            'tax' => $this->tax,
            'total' => $this->total,
            'product' => new ProductResource($this->product),
        ];
    }
}
