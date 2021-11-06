<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Services\RatingService;
use App\Http\Requests\Api\Customer\V1\RatingRequest;
use App\Http\Resources\Api\Customer\V1\RatingResource;


class RatingController extends Controller
{
    public function index(RatingRequest $request, RatingService $service)
    {
        $customer   =   Auth::guard('customer')->user();
        $ratings    =   $service->fetch($request,$customer->id);
        return RatingResource::collection($ratings);
    }

    public function save(RatingRequest $request, RatingService $service)
    {
        $customer = Auth::guard('customer')->user();
        $rating = $service->save($request,$customer->id);
        return new RatingResource($rating);
    }
}
