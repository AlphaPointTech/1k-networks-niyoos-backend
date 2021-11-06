<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Models\GatewayPayment;

use App\Http\Requests\Api\Customer\V1\PaymentGatewayRequest;
use App\Http\Resources\Api\Customer\V1\PaymentGatewayResource;

use App\Services\PaymentService;

class PaymentController extends Controller
{
    public function index(PaymentGatewayRequest $request)
    {
        $gateways = GatewayPayment::get();
        return PaymentGatewayResource::collection($gateways);
    }

    public function verifyPayment(PaymentGatewayRequest $request, PaymentService $service)
    {
    	return $service->verifyPayment($request);
    }

    public function razorpayCallback(Request $request, PaymentService $service)
    {
        return $service->razorpayCallback($request);
    }
}
