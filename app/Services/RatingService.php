<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Services\Service;

use App\Models\Rating;
use App\Http\Requests\Api\Customer\V1\RatingRequest;

class RatingService extends Service
{
    public function fetch(RatingRequest $request,$customer_id)
    {
        $whereData                      =   [];
        $whereData['customer_id']       =   $customer_id;
        if(!empty($request->resource_type))
            $whereData['resource_type']     =   $request->resource_type;
        if(!empty($request->resource_id))
            $whereData['resource_id']       =   $request->resource_id;

        $ratings                =   Rating::where($whereData)->get();
        return $ratings;
    }

    public function save(RatingRequest $request, $customer_id)
    {
        $whereData              =   [
                                        ['customer_id', $customer_id],
                                        ['resource_type', $request->resource_type],
                                        ['resource_id', $request->resource_id]
                                    ];
        $rating                 =   Rating::where($whereData)->first();

        if(empty($rating))
        {
            $rating                 =   new Rating();
            $rating->customer_id    =   $customer_id;
            $rating->resource_type  =   $request->resource_type;
            $rating->resource_id    =   $request->resource_id;
        }

        $rating->rating    =   $request->rating;
        $rating->save();
        return $rating;
    }

}