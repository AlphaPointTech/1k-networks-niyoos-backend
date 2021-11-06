<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $this->loadMissing('storeParam');
        
        return [
            'id'            =>  $this->id,
            'name'          =>  $this->name,
            'address'       =>  $this->address,
            'city'          =>  $this->city,
            'pincode'       =>  $this->pincode,
            'state'         =>  $this->state,
            'mobile'        =>  $this->mobile,
            'email'         =>  $this->email,
            'longitude'     =>  $this->longitude,
            'latitude'      =>  $this->latitude,
            'distance'      =>  $this->distance ?? null,
            'delivery'      =>  $this->isDeliveryEnabled(),
        ];
    }
}
