<?php

namespace App\Models;

use App\Models\Model;

class StockAuditMeta extends Model
{
    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}
