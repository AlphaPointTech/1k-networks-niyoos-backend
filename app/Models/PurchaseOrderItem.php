<?php
namespace App\Models;

use App\Models\Model;

class PurchaseOrderItem extends Model
{
    const STATUS_PROCESSING = "processing";
    const STATUS_CANCELLED = "cancelled";

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
