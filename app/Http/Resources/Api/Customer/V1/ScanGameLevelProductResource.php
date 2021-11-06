<?php


namespace App\Http\Resources\Api\Customer\V1;


use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ScanGameLevelProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'level' => $this->level,
            'allowed_scan_time' => $this->allowed_scan_time,
            'status' => $this->status,
            'started_at' => ($this->started_at != null) ? Carbon::parse($this->started_at)->unix() : null,
            'ended_at' => ($this->ended_at != null) ? Carbon::parse($this->ended_at)->unix() : null,
        ];
    }
}
