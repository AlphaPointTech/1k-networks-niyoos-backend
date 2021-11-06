<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\SendOtpRequest;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Resources\Api\V1\PosUserResource;
use App\Models\PosUser;
use App\Services\PosUserService;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\Auth;
use App\Models\PosLog;
use Carbon\Carbon;

class AuthController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('api');
    }

    public function sendOtp(SendOtpRequest $request, PosUserService $service)
    {
        //TODO:: send otp only for user which is active or has active store.
        // for others, send problem with account, please contact customer care.
        $posUser = PosUser::where('mobile', $request->mobile)->first();
        $service->sendOtp($posUser);
        return response()->json(['message' => "OTP sent successfully"]);
    }

    public function login(LoginRequest $request, PosUserService $service)
    {
        $token = null;
        if (!$token = $this->auth->attempt(['mobile' => $request->mobile, 'otp' => $request->otp])) {
            return response()->json([
                'message' => 'Invalid Credentials',
            ], 401);
        }

        $posUser = $this->auth->user();
        if (!$posUser->status) {
            return response()->json([
                'message' => 'The user is not active. Kindly contact customer care.',
            ], 401);
        }

        $posUser->load('store.latestOrder');
        if(!$posUser->store->status){
            return response()->json([
                'message' => 'The store is inactive. Kindly contact customer care.',
            ], 401);
        }

        $service->resetOtpDetails($posUser);
        $service->verifyMobile($posUser);
        $posUser['token'] = $token;

        //Add login timestamp in POS logs
        $storeId = $posUser->store->id;
        $posLog = PosLog::firstOrNew(['store_id' => $storeId]);
        $posLog->current_version = $request->header('Version');
        $posLog->last_login_at = Carbon::now();
        $posLog->save();

        return (new PosUserResource($posUser))->additional(['token' => $token]);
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

    public function profile()
    {
        $user = $this->auth->user();
        if (!$user->status) {
            return response()->json([
                'message' => 'The user is not active. Kindly contact customer care.',
            ], 401);
        }
        return new PosUserResource($user);
    }
}
