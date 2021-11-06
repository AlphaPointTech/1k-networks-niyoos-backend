<?php

namespace App\Http\Resources\Api\Agent\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StockAudit;

class ProductRequestResource extends JsonResource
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
            'name'=> ucwords($this->name),
            'description'=>$this->description,
            'marketer_name' => $this->marketer,
            'mrp'=> number_format($this->mrp, 2),
            'stock' => (string)$this->getTotalAuditedStock($request->store_id, $this->id),
            'audited_stock' => (string)$this->getTotalAuditedStock($request->store_id, $this->id),
            'uom'=> $this->uom,
            'hsn_sac_code'=> $this->hsn_sac_code,
            'color' => $this->color,
            'status' => $this->status,
        ];
    }

    private function getTotalAuditedStock($storeId, $productId)
    {
        $audit = StockAudit::active()->where('store_id', $storeId)->first();
        if (empty($audit)) {
            return 0;
        }
        $auditedStock = $audit->items->where('product_request_id', $productId)->sum('quantity');
        return $auditedStock;
    }
}
