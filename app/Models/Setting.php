<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /**
    *   Get the stores for customer.
    */
    public function stores()
    {
        return $this->belongsToMany('App\Models\Store', 'customer_store', 'customer_id','store_id','customer_id');
    }
}
