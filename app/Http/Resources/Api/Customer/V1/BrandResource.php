<?php

namespace App\Http\Resources\Api\Customer\V1;

use App\Helpers\Image;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'logo' => Image::getSrc($this->resource),
            'products_count' => $this->when(isset($this->products_count), $this->products_count),
            'icon' => Image::getSrc($this->resource),
            'type' => 'brand',
            'filter_key' => 'brandIds[]',
            'count' => $this->when(isset($this->products_count), $this->products_count),
        ];
    }
}
