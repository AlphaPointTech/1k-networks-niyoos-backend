<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Services\CreditService;
use App\Http\Requests\Api\Customer\V1\CreditRequest;

class CreditController extends Controller
{
    public function save(CreditRequest $request, CreditService $service)
    { 
        $customer = Auth::guard('customer')->user();      
        $service->create($request,$customer->id);
        return response()->json(['data'=> ['success' => true]]);
    }
}
