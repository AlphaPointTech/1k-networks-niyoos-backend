<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Customer\V1\LoyaltyPointResource;
use App\Http\Resources\Api\Customer\V1\LoyaltyPointTimelineResource;
use App\Models\LoyaltyPoint;

class LoyaltyPointController extends Controller
{
    public function index(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        $customer->load('points');

        return new LoyaltyPointResource($customer);
    }

    public function timeline(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        $points = LoyaltyPoint::with('source')->where('customer_id', $customer->id)->orderBy('created_at','desc')->paginate();

        return LoyaltyPointTimelineResource::collection($points);
    }

    public function howitworks(Request $request)
    {
        return view('web.webview.index');
    }
}
