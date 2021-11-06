<?php

namespace App\Http\Resources\Api\V1\Order;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemDiscountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'discount' => (float) $this->value,
            'rule' => !empty($this->rule) ? $this->getRuleInfo($this->rule) : null
        ];
    }

    private function getRuleInfo($rule)
    {
        return [
            'id' => $rule->id,
            'title' => $rule->name,
            'type' => $rule->type,
        ];
    }
}
