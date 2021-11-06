<?php

namespace App\Http\Resources\Api\Agent\V1;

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
        return [
            'id' => $this->id,
            //TODO:: what is this for, check and remove
            'enable_units_entries' => $this->getUnitEntryFlag(),
            'name' => $this->name,
            'gstin' => $this->gstin,
            'address' => $this->address,
            'pincode' => $this->pincode,
            'mobile' => $this->mobile,
        ];
    }

    private function getUnitEntryFlag()
    {
      return !empty(config('app.TEST_STORES')) && in_array($this->id, [config('app.TEST_STORES')]);
    }
}
