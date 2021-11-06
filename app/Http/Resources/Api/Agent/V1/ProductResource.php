<?php

namespace App\Http\Resources\Api\Agent\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StockAudit;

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
        return [
            'id'=> $this->id,
            'nt_id'=> (int)$this->nt_id,
            'name'=> ucwords($this->name),
            'brand'=> !empty($this->brand) ? (new BrandResource($this->brand)) : null,
            'category'=> !empty($this->category) ? (new CategoryResource($this->category)) : null,
            'description' => $this->description,
            'uom'=> $this->uom,
            'mrp'=> (string) $this->mrp,
            'price'=> (string) $this->price,
            'stock' => (string) $this->getTotalInventoryByStore($request->store_id),
            'audited_stock' => (string) $this->getTotalAuditedStock($request->store_id, $this->id),
            'sku' => !empty($this->sku) ? $this->sku : '',
            'color' => $this->color,
        ];
    }

    private function getTotalAuditedStock($storeId, $productId)
    {
        $audit = StockAudit::active()->where('store_id', $storeId)->first();
        if (empty($audit)) {
            return 0;
        }
        $auditedStock = $audit->items->where('product_id', $productId)->sum('quantity');
        return $auditedStock;
    }
}
