<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\BrandResource;
use App\Http\Resources\Api\V1\CategoryResource;

class ProductResource extends JsonResource
{
    protected $withoutFields = [];

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        //TODO:: support for older versions of POS, to be removed later.
        $disableOffer = $request->header('version') >= '1.2' ? true : false;

        $data =  [
            'id' => $this->id,
            'group_id' => $this->group_id,
            'name' => $this->name,
            'uom' => $this->uom,
            'brand' => new BrandResource($this->whenLoaded('brand')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'taxes' => TaxResource::collection($this->taxGroup->taxes),
            'mrp' => (float) $this->mrp,
            'price' => (float) $this->getStorePrice($request->store_id, $disableOffer),
            'prices' => [],
            'hsn_sac_code' => $this->hsn_sac_code,
            'barcode' => $this->barcode,
            'stock' => (float) $this->inventories_sum_quantity,
            'status' => (bool) $this->status,
            'fast_sale' => $this->productStore->fast_sale,
            'fast_tags' => $this->fastTags->pluck('name'),
            'tags' => TagResource::collection($this->tags),
            'is_deleted' => (bool) !$this->productStore->status,
            'settings' => [
                //TODO: remove hack and do proper implementation
                'price_editable' => empty($this->pricing_rule_id),
                'wholesale' => [
                    'enabled' => !empty($this->productStore->wholesale_price),
                    'moq' => $this->productStore->wholesale_moq,
                ]
            ]
        ];

        if(!empty($this->productStore->wholesale_price)) {
            $data['prices'][] = [
                'type' => 'wholesale',
                'value' => (float) $this->productStore->wholesale_price,
                'min_quantity' => $this->productStore->wholesale_moq,
                'max_quantity' => 999,
                'valid_till' => null
            ];
        }

        if (!empty($this->pricing_rule) && !empty($this->rule_price)) {
            $data['prices'][] = [
                'type' => 'retail',
                'value' => $this->rule_price,
                'min_quantity' => 0,
                'max_quantity' => 99999,
                'valid_till' => $this->pricing_rule->end_at ? strtotime($this->pricing_rule->end_at) : null
            ];
        }

        return $this->filterFields($data);
    }

    public function hide(array $fields)
    {
        $this->withoutFields = $fields;
        return $this;
    }

    protected function filterFields($array)
    {
        return collect($array)->forget($this->withoutFields)->toArray();
    }
}
