<?php

namespace App\Models;

use App\Models\Model;

class TaxGroup extends Model
{
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function taxes()
    {
        return $this->hasMany(Tax::class);
    }
}
