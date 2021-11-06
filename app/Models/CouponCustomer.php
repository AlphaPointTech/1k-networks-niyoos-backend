<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Coupon;
use App\Queries\CouponCustomerQueries;

class CouponCustomer extends Model
{
    use CouponCustomerQueries;

    protected $table    =   'coupon_customer';

    protected $fillable = ['revealed'];

    protected $appends = ['type'];

    const TYPE_ACTIVE = 'active';
    const TYPE_EXPIRED = 'expired';
    const TYPE_REDEEMED = 'redeemed';

    /**
    *   Get the Coupon Info.
    */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function scopeActive($query) {
        return $query->where('status', 1);
    }

    public function scopeUsed($query) {
        return $query->where('use_count', '>', 0);
    }

    public function scopeUnused($query) {
        return $query->where('use_count', 0);
    }

    public function getTypeAttribute() {
        $this->loadMissing('coupon');
        if(($this->use_count < $this->coupon->usage_limit) && $this->coupon->valid)
            return 'active';
        if($this->revealed && !$this->coupon->valid)
            return 'expired';
        if($this->use_count === $this->coupon->usage_limit)
            return 'redeemed';
    }

    public function getRedeemableAttribute() {
        $this->loadMissing('coupon');
        if($this->type === 'active')
            return true;
        return false;
    }
}
