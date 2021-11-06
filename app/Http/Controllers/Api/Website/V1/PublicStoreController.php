<?php

namespace App\Http\Controllers\Api\Website\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\PublicStoreRequest;
use App\Http\Resources\Api\V1\PublicStoreResource;
use App\Models\Store;

class PublicStoreController extends Controller
{
    public function index(PublicStoreRequest $request)
    {
        $perPage = $request->per_page ?? 50;

        $stores = Store::paginate($perPage);

        return PublicStoreResource::collection($stores);
    }
}
