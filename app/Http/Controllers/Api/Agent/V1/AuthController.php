<?php

namespace App\Http\Controllers\Api\Agent\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Agent\V1\Auth\SendOtpRequest;
use App\Http\Requests\Api\Agent\V1\Auth\LoginRequest;
use App\Models\Agent;
use App\Services\AgentService;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('agent');
    }

    public function sendOtp(SendOtpRequest $request, AgentService $service)
    {
        $agent = Agent::where('mobile', $request->mobile)->first();
        $service->sendOtp($agent);
        return response()->json(['message' => "OTP sent successfully"]);
    }

    public function login(LoginRequest $request, AgentService $service)
    {
        $token = null;
        if (!$token = $this->auth->attempt(['mobile' => $request->mobile, 'otp' => $request->otp])) {
            return response()->json([
                'message' => 'Invalid Credentials',
            ], 401);
        }

        $agent = $this->auth->user();
        if (!$agent->status) {
            return response()->json([
                'message' => 'The user is not active. Kindly contact customer care.',
            ], 401);
        }

        $service->resetOtpDetails($agent);
        $service->verifyMobile($agent);
        $agent['token'] = $token;

        return response()->json([
            'data' => $agent
        ]);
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
