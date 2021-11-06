<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class LoyaltyPointTimelineResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $createdAtLocal = (new Carbon($this->created_at))->timezone(config('app.timezone_local'))->format('d M Y');

        return [
            'points' => $this->points,
            'description' => $this->getDescription($this),
            'created_at' => $createdAtLocal,
        ];
    }

    private function getDescription($point)
    {
        $description = "";
        switch($point->source_type) {
            case 'order':
                $description = "Order: ". $this->source->ref_id;
                break;
            case 'referral':
                $description = "Referral Bonus";
                break;
            case 'store_incentive':
                $description = "Against the Store Incentive Program";
                break;
        }

        return $description;
    }
}
