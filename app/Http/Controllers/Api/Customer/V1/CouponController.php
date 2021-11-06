<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Services\CouponService;
use App\Models\Coupon;

use App\Http\Requests\Api\Customer\V1\CouponRequest;
use App\Http\Resources\Api\Customer\V1\CouponResource;
use App\Modules\Brainiac\RuleEngine;

class CouponController extends Controller
{
    public function index(CouponRequest $request)
    {
        $storeId = $request->store_id;
        $customer = Auth::guard('customer')->user();
        $coupons = RuleEngine::getCoupons($customer->id, $storeId);
        return CouponResource::collection($coupons);
    }
}
