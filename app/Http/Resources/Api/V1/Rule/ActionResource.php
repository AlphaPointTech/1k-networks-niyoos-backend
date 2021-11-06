<?php

namespace App\Http\Resources\Api\V1\Rule;

use App\Http\Resources\Api\V1\ProductResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ActionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'type' => $this->type,
            'step' => $this->step,
            'quantity' => $this->quantity,
            'value' => $this->value,
            'max' => $this->max,
            'product' => new ProductResource($this->product),
            'stop' => $this->stop,
            'priority' => $this->priority
        ];
    }
}
