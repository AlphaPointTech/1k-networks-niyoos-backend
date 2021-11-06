<?php

namespace App\Models;

use App\Models\Model;
use App\Queries\BrandQueries;

class Brand extends Model
{
    use BrandQueries;

    public function products() {
        return $this->hasMany(Product::class);
    }
}
