<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ChainMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            $chainId = $user->chain_id;
            $request->request->add(['chain_id' => $chainId]);
        }

        return $next($request);
    }
}
