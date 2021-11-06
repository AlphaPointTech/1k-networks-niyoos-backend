<?php


namespace App\Http\Resources\Api\Customer\V1;

use App\Models\Product;
use App\Models\ScanGamePrize;
use App\Models\ScanGameProduct;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ScanGameLevelResource extends JsonResource
{
    public function toArray($request)
    {
        $products = Product::whereIn('products.id', ScanGameProduct::where('scan_game_id', $this->id)->pluck('product_id')->all())
            ->with('brand', 'category')
            ->get();

        return [
            'id' => $this->id,
            'level' => $this->level,
            'allowed_scan_time' => $this->allowed_scan_time,
            'products' => ProductResource::collection($products),
            'prize' => (ScanGamePrize::where('scan_game_id', $this->id)->first() != null) ? new CouponResource(ScanGamePrize::where('scan_game_id', $this->id)->with('coupon')->first()->coupon) : null,
            'status' => $this->status,
            'started_at' => ($this->started_at != null) ? Carbon::parse($this->started_at)->unix() : null,
            'ended_at' => ($this->ended_at != null) ? Carbon::parse($this->ended_at)->unix() : null,
        ];
    }
}
