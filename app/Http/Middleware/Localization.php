<?php

namespace App\Http\Middleware;

use Closure;

class Localization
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
        if($request->hasHeader("X-localization"))
        {
            if(in_array($request->header("X-localization"),config('consumer.SUPPORTED_LANGUAGES')))
            {
                app()->setLocale($request->header("X-localization"));
            }
            
        }

        return $next($request);
    }
}
