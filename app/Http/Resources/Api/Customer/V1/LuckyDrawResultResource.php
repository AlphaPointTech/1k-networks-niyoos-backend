<?php

namespace App\Http\Resources\Api\Customer\V1;

use App\Models\LuckyDrawParticipant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class LuckyDrawResultResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'status' => $this['status'],
            'result' => new LuckyDrawWinnerResource($this['result']),
            'info' => ($this['last_announced_lucky_draw_participation'] != null) ? "Played on " . Carbon::parse($this['last_announced_lucky_draw_participation']->created_at, config('app.timezone'))->timezone(config('app.timezone_local'))->format("d-m-y") : null
        ];
    }
}
