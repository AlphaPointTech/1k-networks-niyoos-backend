<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Customer\V1\StoreResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'subject' =>  $this->subject,
            'description' =>  $this->description,
            'status' => $this->status,
            // 'image' => $this->getImages($this),
        ];
    }

    private function getImages($request)
    {
        if (!empty($request->image)) {
            $images = json_decode($request->image);
            return $images;
        }

        return [];
    }
}
