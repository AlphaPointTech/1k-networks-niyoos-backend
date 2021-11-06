<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class RatingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
                    'rating'            =>  $this->rating,
                    'resource_type'     =>  $this->resource_type,
                    'resource_id'       =>  $this->resource_id,
                    'customer_id'       =>  $this->customer_id,
                    'created_at'        =>  $this->created_at,
                    'updated_at'        =>  $this->updated_at,
                ];
    }
}
