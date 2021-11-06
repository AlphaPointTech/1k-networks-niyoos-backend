<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Auth\LoginRequest;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('web');
    }

    public function index()
    {
        return view('web.login');
    }

    public function login(LoginRequest $request)
    {
        if ($this->auth->validate(['email' => $request->email, 'password' => $request->password])) {
            $user = $this->auth->getLastAttempted();
            //if user is inactive or blocked
            if (!$user->status) {
                return redirect()->back()->with(['error'=> "User is Inactive!"]);
            }
            $this->auth->login($user);

            // Setting default store for view related needs
            // TODO:: move this section to middleware for store check and setting default store to session
            // $store = Store::first();
            // session(['store_id' => $store->id]);
            return redirect()->route('web::dashboard');
        }

        return redirect()->back()->with(['error'=> "Invalid Credentials"]);
    }

    public function logout(Request $request)
    {
        $this->auth->logout();
        return redirect()->route('web::login');
    }
}
