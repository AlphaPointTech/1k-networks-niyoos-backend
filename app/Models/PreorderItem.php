<?php

namespace App\Models;

use App\Models\Model;
use App\Models\Customer;

class PreorderItem extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $casts = [
        'mrp' => 'float',
        'price' => 'float',
        'quantity' => 'float',
        'subtotal' => 'float',
        'tax' => 'float',
        'total' => 'float',
    ];
    public function preorder()
    {
        return $this->belongsTo(Preorder::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
