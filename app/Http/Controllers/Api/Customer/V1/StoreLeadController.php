<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\V1\StoreLeadGenerationRequest;
use App\Services\StoreLeadService;
use Illuminate\Support\Facades\Auth;

class StoreLeadController extends Controller
{
    public function generateLead(StoreLeadGenerationRequest $request, StoreLeadService $service)
    {
        $customer = Auth::guard('customer')->user();
        $storeLead = $service->generateLead($request, $customer);
        return response()->json(["success" => true]);
    }
}
