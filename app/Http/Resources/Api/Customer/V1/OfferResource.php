<?php

namespace App\Http\Resources\Api\Customer\V1;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $locale         =   \App::getLocale();
        $localization   =   json_decode($this->localization,true);
        
        return [
            'id'            =>  $this->id,
            'code'          =>  $this->code,
            'title'         =>  isset($localization[$locale])?$localization[$locale]['title']:$this->title,
            'description'   =>  isset($localization[$locale])?$localization[$locale]['description']:$this->description,
            'valid_from'    =>  $this->valid_from,
            'valid_to'      =>  $this->valid_to,
            'is_valid'      =>  (Carbon::parse($this->valid_to)->gt(Carbon::now()) && Carbon::parse($this->valid_from)->lt(Carbon::now()))?true:false,
            'type'          =>  $this->type,
            'server_time'   =>  Carbon::now()->toDateTimeString()
        ];
    }
}
