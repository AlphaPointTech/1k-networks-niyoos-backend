<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDevice extends Model
{
    protected $fillable = ['customer_id', 'fcm_token', 'device_id'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function scopeNotBlocklisted()
    {
        return $this->where('blocklist', 0);
    }
}
