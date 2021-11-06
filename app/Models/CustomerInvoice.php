<?php

namespace App\Models;

use App\Models\Model;

class CustomerInvoice extends Model
{
    /**
    *   Get the Coupon History for this customer.
    */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }


    public function order()
    {
        return $this->belongsTo(Order::class, 'invoice_number', 'invoice_number');
    }
}
