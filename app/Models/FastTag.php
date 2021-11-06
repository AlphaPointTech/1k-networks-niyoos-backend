<?php

namespace App\Models;

use App\Models\Model;

class FastTag extends Model
{
    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}
