<?php

namespace App\Models;

use App\Models\Model;

class OrderMeta extends Model
{
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
