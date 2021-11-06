<?php

namespace App\Http\Resources\Api\Customer\V1;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CouponResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->rule->name,
            'description' => $this->rule->description,
            'terms' => empty($this->rule->terms) ? [] : explode("\n", $this->rule->terms),
            'expires_at' => Carbon::parse($this->expires_at)
        ];
    }
}
