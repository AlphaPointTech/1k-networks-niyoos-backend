<?php

namespace App\Models;

use App\Models\Model;

class PosLog extends Model
{
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
