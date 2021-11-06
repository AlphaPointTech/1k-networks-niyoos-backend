<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use App\Http\Requests\Api\Customer\V1\CustomerRequest;
use App\Http\Resources\Api\Customer\V1\CustomerResource;

class CustomerController extends Controller
{
    public function getProfile(CustomerRequest $request)
    {
        $customer = Auth::guard('customer')->user();
        return new CustomerResource($customer);
    }

    public function createProfile(CustomerRequest $request, CustomerService $service)
    {
        $customer = Auth::guard('customer')->user();
        if(isset($request->verified) && !is_numeric($request->verified)) {
          $verified = ($request->verified == 'true') ? 1 : 0;
          $request->merge(['verified' => $verified]);
        }
        $customer = $service->createProfile($request, $customer);
        return new CustomerResource($customer);
    }

    public function updateProfile(CustomerRequest $request, CustomerService $service)
    {
        $customer = Auth::guard('customer')->user();
        if(isset($request->verified) && !is_numeric($request->verified)) {
          $verified = ($request->verified == 'true') ? 1 : 0;
          $request->merge(['verified' => $verified]);
        }
        $customer = $service->update($request, $customer);
        return new CustomerResource($customer);
    }

    public function getCoupons(CustomerRequest $request)
    {
        return response()->json(['data' => []]);
    }

    public function storeToken(Request $request, CustomerService $service)
    {
        $customer = Auth::guard('customer')->user();
        $token = $request->token;
        $deviceId = $request->device_id;

        if($token) {
            $service->saveToken($token, $deviceId, $customer->id);
        }
    }
}
