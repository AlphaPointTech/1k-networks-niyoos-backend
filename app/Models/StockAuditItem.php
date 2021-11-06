<?php

namespace App\Models;

use App\Models\Model;

class StockAuditItem extends Model
{
    public function audit()
    {
        return $this->belongsTo(StockAudit::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productRequest()
    {
        return $this->belongsTo(ProductRequest::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
