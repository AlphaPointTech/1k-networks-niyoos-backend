<?php

namespace App\Models;

use App\Models\Model;
use App\Queries\InventoryQueries;

class Inventory extends Model
{
    use InventoryQueries;
    protected $touches = ['product'];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function transactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function auditMeta()
    {
        return $this->hasMany(StockAuditMeta::class);
    }
}
