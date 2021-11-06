<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;
use App\Models\PosLog;

class PosLogsMiddleware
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
        $storeId = $request->store_id;
        $hash = $request->header('Hash');
        $version = $request->header('Version');

        $posLog = PosLog::firstOrNew(['store_id' => $storeId]);
        $posLog->synced_at = Carbon::now();
        $posLog->current_version = $version . '-' . $hash;
        if ($posLog->getOriginal('current_version') != $posLog->current_version) {
            $posLog->upgraded_at = Carbon::now();
        }
        $posLog->save();

        return $next($request);
    }
}
