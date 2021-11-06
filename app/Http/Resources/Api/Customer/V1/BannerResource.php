<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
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
            'id'            =>  $this->id,
            'imageUrl'      =>  $this->file,
            'actionUrl'     =>  $this->link,
            'position'      =>  json_decode($this->position),
            'valid_from'    =>  $this->valid_from,
            'valid_to'      =>  $this->valid_to,
        ];
    }
}
