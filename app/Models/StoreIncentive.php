<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use App\Models\Model;

class StoreIncentive extends Model
{
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
