<?php

namespace App\Http\Resources\Api\Customer\V1;

use App\Helpers\Image;
use App\Helpers\ResourceHelper;
use App\Http\Resources\Api\V1\CategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\BrandResource;
use Illuminate\Support\Facades\Log;

class ProductListingResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $offers = null; //$this->transformRules($this->appliedRules);
        $data = [
            'id' => $this->id,
            'name' => ucwords($this->name),
            'slug' => str_slug($this->name),
            'brand' => !empty($this->brand) ? (new BrandResource($this->brand)) : null,
            'mrp' => floatval($this->mrp),
            'attributes' => $this->attributes,
            'uom' => $this->uom,
            'stepper' => ResourceHelper::productStepper($this->uom),
            'price' => $this->dynamic_price - $this->discount,
            'image_url' => Image::getSrc($this->resource),
            'category' => !empty($this->category) ? (new CategoryResource($this->category)) : null,
            'description' => $this->description,
            'hsn_sac_code' => $this->hsn_sac_code,
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'color' => $this->color,
            'offers' => $offers,
        ];

        // if (isset($this->inventories_sum_quantity)) {
            $data['stock'] = [
                'available' => isset($this->inventories_sum_quantity) && $this->inventories_sum_quantity > 0
            ];
        // }

        return $data;
    }

    private function transformRules($rules)
    {
        $offers = null;
        if (!empty($rules)) {
            foreach ($rules->sortBy('position') as $rule) {
                $offers[] =  ['id' => $rule->id, 'name' => $rule->name, 'position' => $rule->position];
            }
        }

        return $offers;
    }
}
