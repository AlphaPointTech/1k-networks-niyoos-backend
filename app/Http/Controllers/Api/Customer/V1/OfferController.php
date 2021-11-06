<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Services\OfferService;
use App\Models\Offer;
use App\Http\Requests\Api\Customer\V1\OfferRequest;
use App\Http\Resources\Api\Customer\V1\OfferResource;

class OfferController extends Controller
{
    public function index(OfferRequest $request)
    {
        $offers = Offer::get();
        return OfferResource::collection($offers);
    }

    public function detail(OfferRequest $request, $id)
    {
        $offer = Offer::find($id);

        if(empty($offer))
            return response()->json(['message' => 'Not Found.'], 404);

        return new OfferResource($offer);
    }
}
