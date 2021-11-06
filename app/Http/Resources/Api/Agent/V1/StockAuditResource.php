<?php

namespace App\Http\Resources\Api\Agent\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Agent\V1\StoreResource;
use Carbon\Carbon;

class StockAuditResource extends JsonResource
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
            'id' => $this->id,
            'store' => new StoreResource($this->store),
            'start_at' => $this->start_at_local,
            'ended_at' => $this->ended_at,
        ];
    }

    private function getUnitEntryFlag()
    {
      return !empty(config('app.TEST_STORES')) && in_array($this->id, [config('app.TEST_STORES')]);
    }
}
