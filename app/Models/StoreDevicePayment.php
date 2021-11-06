<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreDevicePayment extends Model
{
    use HasFactory;

    protected $fillable = ['serial_no',
        'amount',
        'payment_mode',
        'txn_id',
        'status',
        'posting_date',
        'ezetap_response',
        'client_ip'
    ];
    protected $casts = [
        'ezetap_response' => 'array'
    ];
}
