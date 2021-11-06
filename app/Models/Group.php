<?php

namespace App\Models;

use App\Models\Model;

class Group extends Model
{
    public function products()
    {
        return $this->hasMany(Product::class);
    }
        
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
