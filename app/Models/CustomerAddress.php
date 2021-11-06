<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CustomerAddress extends Model
{
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function scopeOrderByDistance($query, $lat, $lng)
    {
        $query->select(
            '*',
            DB::raw("
            (6371 * acos(
               cos( radians($lat) )
             * cos( radians( customer_addresses.latitude ) )
             * cos( radians( customer_addresses.longitude ) - radians($lng) )
             + sin( radians($lat) )
             * sin( radians( customer_addresses.latitude ) )
               ) )
             AS distance ")
        )
            ->orderByRaw('distance');
    }
}
