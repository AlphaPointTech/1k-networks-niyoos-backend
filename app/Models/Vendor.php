<?php

namespace App\Models;

use App\Models\Model;

class Vendor extends Model
{
    public function products()
    {
        return $this->belongsToMany(Product::class)->withPivot('vendor_product_id');
    }
}
