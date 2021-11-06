<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Customer;
use Carbon\Carbon;

class CouponService extends Service
{
    public function toggleVisibility(Coupon $coupon)
    {
        $coupon->is_visible = $coupon->is_visible == 0 ? 1 : 0;
        $coupon->save();

        return $coupon;
    }

    public function create($ruleId, $couponCode, $customerId, bool $isVisible, $activatesAt, $expiresAt)
    {
        $coupon = new Coupon();
        $coupon->rule()->associate($ruleId);
        $coupon->code = $couponCode;
        $coupon->is_visible = $isVisible;
        $coupon->customer_id = $customerId;
        $coupon->activates_at = $activatesAt;
        $coupon->expires_at = $expiresAt;

        $coupon->save();
        return $coupon;
    }

    /*
     * function generates customer specific coupon, which takes customer id as input param
     * Coupon is generated based on combinations of customer's referral code (unique),
     * current week number, month number and year number.
     *
     */
    public function generateCustomerSpecificCouponCode($customerId)
    {
        $referralCode = Customer::find($customerId)->referral_code;
        $timeStamp = Carbon::now()->unix();
        return "{$referralCode}{$timeStamp}";
    }
}
