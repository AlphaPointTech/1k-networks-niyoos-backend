<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store;
use App\Http\Resources\Api\V1\StoreResource;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $store = Store::with('storeParam')->find($request->store_id);
        abort_if(empty($store), 404);

        return new StoreResource($store);
    }
}
