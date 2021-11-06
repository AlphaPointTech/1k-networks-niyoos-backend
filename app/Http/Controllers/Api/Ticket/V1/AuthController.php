<?php

namespace App\Http\Controllers\Api\Ticket\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Ticket\V1\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('users');
    }

    public function login(Request $request)
    {
        $token = null;
        if (!$token = $this->auth->attempt(['email' => $request->email, 'password' => $request->password])) {
            return response()->json([
                'message' => 'Invalid Credentials',
            ], 401);
        }
        $user = $this->auth->user();
        $data = new UserResource($user);
        return response()->json([
            'data' => $data,
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->header('Authorization');
        $this->auth->invalidate($token);
        return response()->json(['message' => 'Logged Out successfully']);
    }
}
