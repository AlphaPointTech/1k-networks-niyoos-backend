<?php

namespace App\Models;

use App\Models\Model;
use App\Models\Customer;

class Preorder extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $casts = [
        'subtotal' => 'float',
        'tax' => 'float',
        'rounded' => 'float',
        'total' => 'float',
    ];
    public function items()
    {
        return $this->hasMany(PreorderItem::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
