<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Helpers\Image;

class CategoryResource extends JsonResource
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
            'icon' => Image::getSrc($this->resource),
            'products_count' => $this->when(isset($this->products_count), $this->products_count),
            'type' => 'collection',
            'product_count' => $this->when(isset($this->products_count), $this->products_count),
            'count' => $this->when(isset($this->products_count), $this->products_count),
        ];
    }
}
