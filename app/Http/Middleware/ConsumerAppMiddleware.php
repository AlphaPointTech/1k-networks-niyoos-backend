<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\Store;

class ConsumerAppMiddleware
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
        $storeId = $request->header('storeid');
        $appVersion = $request->header('X-VERSION');
        $deviceId = $request->header('X-DEVICE-ID');

        $customer = Auth::guard('customer')->user();
        if(!$customer->status) {
            $message = "Your account is inactive. Please contact customer support.";
            return response()->json(['message' => $message , 'error' => $message], 401);
        }

        $appVersion = $request->header('X-VERSION');
        if($appVersion < 20000) {
            $message = "Your app is outdated. Kindly update your app from Google Playstore.";
            return response()->json(['message' => $message, 'error' => $message], 422);
        }

        if(empty($storeId)) {
            abort(403, "Missing or Invalid params. Cannot complete request.");
        }
        else {
            $store = Store::with('storeParam')->active()->find($storeId);
            if (empty($store) || !$store->isAppEnabled()) {
                abort(403, "Missing or Invalid params. Cannot complete request.");
            }

            $request->request->add(['store_id' => $storeId]);
        }

        $request->request->add(['device_id' => $deviceId]);
        $request->request->add(['app_version' => $appVersion]);
        return $next($request);
    }
}
