<?php

namespace App\Http\Resources\Api\Customer\V1;

use App\Models\Coupon;
use Illuminate\Http\Resources\Json\JsonResource;

class LuckyDrawWinnerResource extends JsonResource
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
            'ticket_number' => $this->ticket_number,
            'coupon' => new CouponResource(Coupon::with('rule')->find($this->coupon->id)),
        ];
    }
}
