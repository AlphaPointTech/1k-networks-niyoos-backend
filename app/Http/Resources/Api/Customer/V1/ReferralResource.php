<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ReferralResource extends JsonResource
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
                    'first_name'            =>  $this->customer->first_name,
                    'last_name'            	=>  $this->customer->last_name,
                    'mobile'            	=>  $this->customer->mobile,
                    'created_at'            =>  $this->created_at,
                ];
    }
}
