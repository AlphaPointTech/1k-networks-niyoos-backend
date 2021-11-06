<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Customer\V1\StoreResource;

class SettingResource extends JsonResource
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
            'customer_id'       =>  $this->customer_id,
            'store'             =>  new StoreResource($this->stores()->orderBy('created_at', 'desc')->first()),
            'settings'          =>  json_decode($this->data)
        ];
    }
}
