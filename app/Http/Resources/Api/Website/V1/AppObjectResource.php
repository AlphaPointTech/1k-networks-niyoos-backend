<?php

namespace App\Http\Resources\Api\Website\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Helpers\ResourceHelper;
use App\Http\Resources\Api\Customer\V1\ProductResource;

class AppObjectResource extends JsonResource
{
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'locale' => $this->locale,
            'store_id' => $this->store_id,
            'images' => ResourceHelper::AppImagesObject($this->images)
        ];

        if($this->getTable() === 'products') {
            $product = $this->resource;
            $inventory = $product->getTotalInventoryByStore($request->store_id);
            $product['inventories_sum_quantity'] = $inventory;
            $data['product'] = new ProductResource($product);
        }

        return $data;
    }
}
