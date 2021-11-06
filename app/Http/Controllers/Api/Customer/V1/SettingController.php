<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Services\SettingService;
use App\Models\Setting;
use App\Http\Requests\Api\Customer\V1\SettingRequest;
use App\Http\Resources\Api\Customer\V1\SettingResource;

class SettingController extends Controller
{
    public function index(SettingRequest $request)
    {
        $customer = Auth::guard('customer')->user();
        $settings = Setting::where('customer_id', $customer->id)->first();
        if(empty($settings))
            return response()->json(['message' => 'Not Found.'], 404);
        return new SettingResource($settings);
    }

    public function save(SettingRequest $request, SettingService $service)
    {
        $customer = Auth::guard('customer')->user();
        $settings = $service->save($request,$customer->id);
        return new SettingResource($settings);
    }
}
