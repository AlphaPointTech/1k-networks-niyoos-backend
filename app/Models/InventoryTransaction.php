<?php

namespace App\Models;

use App\Models\Model;
use App\Models\Inventory;

class InventoryTransaction extends Model
{
    const TYPE_INIT = "init";
    const TYPE_WRITE_OFF = "write-off";
    const TYPE_SALE = "sale";
    const TYPE_RETURN = "return";

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function source()
    {
        return $this->morphTo();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
