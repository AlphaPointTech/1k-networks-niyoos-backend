<?php

namespace App\Http\Resources\Api\Customer\V1;

use App\Helpers\Image;
use App\Helpers\ResourceHelper;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Customer\V1\BrandResource;
use App\Http\Resources\Api\Customer\V1\CategoryResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'name' => ucwords($this->name),
            'mrp' => $this->mrp,
            'price' => $this->dynamic_price - $this->discount,
            'uom' => $this->uom,
            'description' => $this->description,
            'hsn_sac_code' => $this->hsn_sac_code,
            'barcode' => $this->barcode,
            'image_url' => Image::getSrc($this->resource),
            'stepper' => ResourceHelper::productStepper($this->uom),
            'brand' => new BrandResource($this->whenLoaded('brand')),
            'category' => new CategoryResource($this->whenLoaded('category')),
        ];

        // if (isset($this->inventories_sum_quantity)) {
            $data['stock'] = [
                'available' => isset($this->inventories_sum_quantity) && $this->inventories_sum_quantity > 0
            ];
        // }

        return $data;
    }

    public static function skip_nulls($resource)
    {
        $resource = array_filter($resource);
        return JsonResource::collection($resource);
    }
}
