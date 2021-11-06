<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Customer\V1\ProductResource;

class OrderItemResource extends JsonResource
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
            'id'                    =>  $this->id,
            'product'               =>  new ProductResource($this->product),
            'mrp'                   =>  $this->mrp,
            'price'                 =>  $this->price,
            'uom'                   =>  $this->uom,
            'quantity'              =>  $this->quantity,
            'subtotal'              =>  $this->subtotal,
            'discount'              =>  $this->discount,
            'tax'                   =>  $this->tax,
            'total'                 =>  $this->total,
            'status'                =>  $this->status,
        ];
    }
}
