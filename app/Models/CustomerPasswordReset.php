<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPasswordReset extends Model
{
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
