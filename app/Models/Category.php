<?php

namespace App\Models;

use App\Models\Model;

class Category extends Model
{
    public function products() {
        return $this->hasMany(Product::class);
    }
}
