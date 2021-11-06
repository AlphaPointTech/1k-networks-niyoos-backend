<?php


namespace App\Http\Resources\Api\Customer\V1;


use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class LuckyDrawResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'info' => "Results will be announced on " . Carbon::parse($this->end_date, config('app.timezone'))->timezone(config('app.timezone_local'))->addSecond()->format("d-m-y H:i")
        ];
    }
}
