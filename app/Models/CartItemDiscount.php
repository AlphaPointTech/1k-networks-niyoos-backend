<?php

namespace App\Models;

class CartItemDiscount extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    public function product()
    {
        return $this->hasOne(Product::class);
    }

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }

    public function rule()
    {
        return $this->belongsTo(Rule::class);
    }
}
