<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Services\FeedbackService;
use App\Http\Requests\Api\Customer\V1\FeedbackRequest;

class FeedbackController extends Controller
{
    public function save(FeedbackRequest $request, FeedbackService $service)
    {
        $customer	=	Auth::guard('customer')->user();
        $feedback = $service->create($request, $customer);
        return response()->json(['data'=> ['success' => true]]);
    }
}
