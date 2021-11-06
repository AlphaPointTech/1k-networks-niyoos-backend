<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use App\Models\Model;

class StoreParam extends Model
{
    const MAX_DELIVERY_DISTANCE = 5;

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
