<?php

namespace App\Models;

use App\Models\Model;

class Tag extends Model
{

    public const TYPE_PRODUCT = 'product';
    public const TYPE_CUSTOMER = 'customer';

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class);
    }

}
