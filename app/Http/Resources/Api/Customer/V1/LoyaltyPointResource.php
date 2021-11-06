<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class LoyaltyPointResource extends JsonResource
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
                'earned'    =>  $this->earned_points,
                'redeemed'  =>  $this->redeemed_points,
                'balance'   =>  $this->balance_points,
        ];
    }
}
