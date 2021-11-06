<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerAddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'title' => $this->title,
            'address' => $this->address,
            'landmark' => $this->landmark,
            'city' => new CityResource($this->city),
            'state' => $this->city->state->name,
            'pincode' => $this->pincode,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude
        ];

        if (isset($this->is_deliverable))
            $data['is_deliverable'] = $this->is_deliverable;
        return $data;
    }
}
