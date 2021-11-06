<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\JWTException;

use App\Http\Requests\Api\Customer\V1\CustomerRequest;
use App\Http\Resources\Api\Customer\V1\CustomerResource;

use App\Http\Requests\Api\Customer\V1\Auth\SendOtpRequest;
use App\Http\Requests\Api\Customer\V1\Auth\LoginRequest;
use App\Services\CustomerService;
use App\Models\Customer;
use App\Models\CustomerDevice;

use App\Models\City;
use App\Http\Resources\Api\Customer\V1\CityResource;

class AuthController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('customer');
    }

    public function sendOtp(SendOtpRequest $request, CustomerService $service)
    {
        $response = array();
        $response['type'] = 'login';

        $mobile = $request->mobile;
        if (!(strpos($request->mobile, '+91') === 0)) {
          $mobile = '+91'.$mobile;
        }

        $customer = Customer::where('mobile', $mobile)->first();
        if(empty($customer))
        {
            $customer = $service->create(new CustomerRequest($request->all()));
            $response['type'] = 'register';
        }

        //Device Blocklist Check
//        $deviceId = $request->header('X-DEVICE-ID');
//        $device = CustomerDevice::where(['customer_id' => $customer->id, 'blocklist' => 1, 'device_id' => $deviceId])->first();
//        if($device) {
//            $message = "Your device has been deactivated due to security reasons. Kindly contact customer support.";
//            return response()->json(['message' => $message , 'error' => $message], 401);
//        }

        $service->sendOtp($customer);
        $response['message'] = "OTP sent successfully";
        return response()->json($response);
    }

    public function login(LoginRequest $request, CustomerService $service)
    {
        $token = null;

        $mobile = $request->mobile;
        if (!(strpos($request->mobile, '+91') === 0)) {
          $mobile = '+91'.$mobile;
        }
        if (!$token = $this->auth->attempt(['mobile' => $mobile, 'otp' => $request->otp])) {
            return response()->json([
                'message' => 'Invalid Credentials',
            ], 401);
        }

        $customer = $this->auth->user();
        if (!$customer->status) {
            return response()->json([
                'message' => 'The user is not active. Kindly contact customer support.',
            ], 401);
        }

        $service->resetOtpDetails($customer);
        $service->createReferral($customer);
        $response = [];
        $response['data'] = new CustomerResource($customer);
        $response['age_group'] = config('consumer.AGE_GROUPS');
        $response['cities'] = CityResource::collection(City::get());
        $response['token'] = $token;
        return response()->json($response);
    }

    public function logout()
    {
        try {
            $this->auth->invalidate();
            return response()->json([
               'message' => 'User logged out successfully'
           ]);
        } catch (JWTException $exception) {
            return response()->json([
               'message' => 'Cannot logout! Please contact tech team.'
           ], 500);
        }
    }
}
