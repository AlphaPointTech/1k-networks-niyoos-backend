<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PosStoreHeaderMiddleware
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
        $storeId = $request->header('StoreId');
        if(empty($storeId)){
            abort(403, "Store Id is missing");
        }

        //checking if auth user has store access
        if(!$this->hasStoreAccess($storeId)){
            abort(403, "Unauthorized Attempt!");
        }

        $request->request->add(['store_id' => $storeId]);
        return $next($request);
    }

    private function hasStoreAccess($storeId): bool
    {
        $user = Auth::guard('api')->user();
        if($user->store_id == $storeId) {
            return true;
        }

        return false;
    }
}
