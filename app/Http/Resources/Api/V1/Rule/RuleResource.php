<?php

namespace App\Http\Resources\Api\V1\Rule;

use App\Http\Resources\Api\V1\ProductResource;
use App\Models\Expression;
use Illuminate\Http\Resources\Json\JsonResource;

class RuleResource extends JsonResource
{
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->name,
            'position' => $this->position,
            'stop' => $this->should_stop,
            'description' => $this->description,
            'actions' => ActionResource::collection($this->actions),
            'start_at' => strtotime($this->start_at),
            'end_at' => empty($this->end_at) ? null : strtotime($this->end_at),
            'attributes' => $this->mapAttributes($this->attributes)
        ];

        if ($this->coupons->isNotEmpty()) {
            $coupon = $this->coupons->first();
            $data['coupon'] = [
                'id' => $coupon->id,
                'code' => $coupon->code
            ];
        }
        return $data;
    }

    private function mapAttributes($attributes)
    {
        $mappedAttributes = [];
        foreach ($attributes as $attribute => $operators) {
            $mappedOperators = [];
            foreach ($operators as $operator => $operatorExpressions) {
                $mappedOperators[$operator] = $operatorExpressions->map(function ($item) {
                    return [
                        'name' => $item->name,
                        'operator' => $item->operator,
                        'value' => $item->value,
                        'max_value' => $item->max_value
                    ];
                })->toArray();
            }
            $mappedAttributes[$attribute] = $mappedOperators;
        }
        return $mappedAttributes;
    }
}
