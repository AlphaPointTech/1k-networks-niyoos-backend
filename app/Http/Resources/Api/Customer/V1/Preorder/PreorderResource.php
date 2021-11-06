<?php

namespace App\Http\Resources\Api\Customer\V1\Preorder;

use Illuminate\Http\Resources\Json\JsonResource;

class PreorderResource extends JsonResource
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
            'subtotal' => $this->subtotal,
            'tax' => $this->tax,
            'rounded' => $this->rounded,
            'total' => $this->total,
            'items' => PreorderItemResource::collection($this->items),
            'payment_methods' => $this->getPaymentMethods()
        ];
    }

    private function getPaymentMethods()
    {
        return [
            'cash' => new \stdClass(),
            'online' => new \stdClass()
        ];
    }
}
