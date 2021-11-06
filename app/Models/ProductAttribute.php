<?php

namespace App\Models;

class ProductAttribute extends Model
{
    protected $table='product_attributes';
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }
}
