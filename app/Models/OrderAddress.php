<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderAddress extends Model
{
    public function orders()
    {
        return $this->hasMany(Order::class,'shipping_address_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
