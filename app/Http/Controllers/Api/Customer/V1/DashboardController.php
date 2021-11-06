<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Services\BannerService;
use App\Http\Resources\Api\Customer\V1\BannerResource;

use App\Models\Offer;
use App\Http\Resources\Api\Customer\V1\OfferResource;

use App\Models\CouponCustomer;
use App\Http\Resources\Api\Customer\V1\CouponCustomerResource;


use App\Services\LoyaltyPointService;
use App\Http\Resources\Api\Customer\V1\LoyaltyPointResource;

use App\Models\Order;
use App\Http\Resources\Api\Customer\V1\OrderResource;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $response                   =   [];
        $customer = Auth::guard('customer')->user();

        $bannerService              =   new BannerService();
        $banners                    =   $bannerService->getAllBanners();
        $response['banners']        =   BannerResource::collection($banners);

        $coupons                    =   CouponCustomer::where('customer_id', $customer->id)->with('coupon')->get();
        $response['coupon']         =   CouponCustomerResource::collection($coupons);

        $offers                     =   Offer::all();
        $response['offers']         =   OfferResource::collection($offers);

        $LoyaltyPointService        =   new LoyaltyPointService();
        $points                     =   $LoyaltyPointService->getPoints($customer->id);

        if(!empty($points))
            $points                 =   new LoyaltyPointResource($points);

        $response['points']         =   $points;

        $orders                     =   Order::where('customer_id',$customer->id)->with('store', 'items')->orderBy('created_at', 'desc')->get();
        $response['orders']         =   OrderResource::collection($orders);

        return $response;
    }

}
