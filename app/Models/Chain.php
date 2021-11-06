<?php

namespace App\Models;

use App\Models\Model;

class Chain extends Model
{
    public function stores()
    {
        return $this->hasMany(Store::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
