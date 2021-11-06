<?php


namespace App\Http\Controllers\Api\V1;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PaymentCallbackService;
use Illuminate\Support\Facades\Log;

class PaymentCallbackController extends Controller
{
    public function ezetap(Request $request, PaymentCallbackService $paymentCallbackService)
    {
        $paymentCallbackService->create($request);
        return response()->json(['success' => true]);
    }
}
