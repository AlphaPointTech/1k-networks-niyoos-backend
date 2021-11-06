<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    const SOURCE_MANUAL = "manual";
    const SOURCE_OFFER = "offer";

    protected $fillable = ['product_id', 'source'];

    protected $casts = [
        'mrp' => 'float',
        'price' => 'float',
        'quantity' => 'float',
        'subtotal' => 'float',
        'discount' => 'float',
        'tax' => 'float',
        'total' => 'float',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function parent()
    {
        return $this->belongsTo(CartItem::class, 'parent_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function discounts()
    {
        return $this->hasMany(CartItemDiscount::class);
    }

    public function rules()
    {
        return $this->belongsToMany(Rule::class, 'cart_item_rules')->withPivot('value');
    }

    public function rule()
    {
        return $this->hasOne(CartItemDiscount::class, 'cart_item_id', 'id');
    }
}
