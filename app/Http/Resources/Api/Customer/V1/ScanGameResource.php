<?php


namespace App\Http\Resources\Api\Customer\V1;


use App\Models\ScanGame;
use Illuminate\Http\Resources\Json\JsonResource;

class ScanGameResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'levels' => ScanGameLevelResource::collection($this['scan_games']),
            'rules' => ScanGame::RULES,
            'lucky_draw' => new LuckyDrawResource($this['lucky_draw']),
            'last_lucky_draw_result' => new LuckyDrawResultResource($this['last_lucky_draw_result']),
            'valid' => $this['valid'],
            'store_id' => $this['store_id']
        ];
    }
}
