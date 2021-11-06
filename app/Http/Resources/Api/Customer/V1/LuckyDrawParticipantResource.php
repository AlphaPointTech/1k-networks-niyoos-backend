<?php


namespace App\Http\Resources\Api\Customer\V1;


use Illuminate\Http\Resources\Json\JsonResource;

class LuckyDrawParticipantResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'ticket_number' => $this->ticket_number
        ];
    }
}
