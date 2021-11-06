<?php

namespace App\Models;

use App\Models\Model;

class PurchaseOrder extends Model
{

    const STATUS_GENERATED = "generated";
    const STATUS_PROCESSING = "processing";
    const STATUS_CANCELLED = "cancelled";

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function groupItems()
    {
        return $this->hasMany(GroupPurchaseOrderItem::class);
    }

}
