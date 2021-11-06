<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class EzetapIpMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        Log::info('Ezetap ip address'.request()->ip());
        Log::info(request()->server('SERVER_ADDR'));
        if (App::environment('production')) {
            $whiteList = array('178.79.181.249', '35.154.115.241', '13.127.18.86', '13.126.2.103', '172.31.30.56');
            if (!in_array(request()->server('SERVER_ADDR'), $whiteList)) {
                $message = "Your ip is blacklisted. Please contact us for further support.";
                return response()->json(['message' => $message, 'error' => $message], 401);
            }
        }
        return $next($request);
    }
}
