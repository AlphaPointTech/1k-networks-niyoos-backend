<?php

namespace App\Models;

use DateTime;
use DateTimeZone;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ["name", "is_visible", "rule_id", "activates_at", "expires_at"];

    public function scopeActive($query)
    {
        $currentDateTime = (new DateTime("now", new DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
        $query->where('activates_at', '<=', $currentDateTime)->where(function ($subQuery) use ($currentDateTime) {
            $subQuery->whereNull('expires_at')->orWhere('expires_at', '>=', $currentDateTime);
        });
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', 1);
    }

    public function scopeForCustomer($query, $customerId)
    {
        return $query->where(function ($subquery) use ($customerId) {
            $subquery->whereNull('customer_id')->orWhere('customer_id', $customerId);
        });
    }

    public function rule()
    {
        return $this->belongsTo(Rule::class);
    }
}
