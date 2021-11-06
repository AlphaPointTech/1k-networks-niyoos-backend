<?php

namespace App\Models;

use App\Models\Model;

class LoyaltyPoint extends Model
{
    const CATEGORY_EARN = "earn";
    const CATEGORY_REFUND = "refund";
    const CATEGORY_REVERSAL = "reversal";
    const CATEGORY_PAYMENT = "payment";
    const CATEGORY_MANUAL = "manual";

    public function source()
    {
        return $this->morphTo();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
