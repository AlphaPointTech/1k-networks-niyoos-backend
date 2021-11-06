<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\V1\StoreRequest;
use App\Http\Resources\Api\Customer\V1\StoreResource;
use App\Models\Store;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    public function index(StoreRequest $request)
    {
        $storeQuery = Store::with('storeParam')->consumer()->withoutTestStores();
        //Checking whether customer belongs to INTERNAL tag so that skip distance and limit conditions for store query
        $customer = Auth::guard('customer')->user()->load('tags');
        $isInternal = $customer->tags->containsStrict('name','Internal');
        $limit = $isInternal ? 100 : 20 ;

        if (App::environment('production') && !$isInternal) {
            $distanceLimit = 10;
            if ($request->has('latitude') && $request->has('longitude')) {
                $storeQuery = $storeQuery
                    ->orderByDistance($request->latitude, $request->longitude)
                    ->having('distance', '<', $distanceLimit);
            }
        }
        $stores = $storeQuery->limit($limit)->get();
        return StoreResource::collection($stores);
    }
}
