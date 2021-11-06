<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Api\Customer\V1\ReferralRequest;
use App\Http\Resources\Api\Customer\V1\ReferralResource;
use App\Models\Referral;

class ReferralController extends Controller
{
    public function index(ReferralRequest $request)
    {
        $customer = Auth::guard('customer')->user();
        $referrals = Referral::with('customer')->where('referral_id', $customer->id)->get();
        return ReferralResource::collection($referrals);
    }

    public function howitworks(Request $request)
    {
        return view('web.webview.index');
    }
}
