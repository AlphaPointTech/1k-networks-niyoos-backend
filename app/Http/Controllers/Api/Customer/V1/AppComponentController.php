<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Http\Resources\Api\Customer\V1\AppComponentResource;
use App\Models\AppComponent\AppComponent;
use App\Services\AppComponentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class AppComponentController extends Controller
{
    public function index($page, Request $request, AppComponentService $service)
    {
        $customer = Auth::guard('customer')->user();
        abort_if(!in_array($page, array_keys(AppComponent::getConstants('page'))), 422, 'Page invalid');
        // abort_if(empty($request->store_id), 422, 'Store id is required');
        return AppComponentResource::collection($service->getComponents($page,$request));
    }
}
