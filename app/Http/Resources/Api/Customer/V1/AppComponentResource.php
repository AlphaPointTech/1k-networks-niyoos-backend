<?php

namespace App\Http\Resources\Api\Customer\V1;

use App\Helpers\ResourceHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class AppComponentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'rows_count' => $this->rows_count,
            'columns_count' => $this->columns_count,
            'order' => $this->order,
            // 'active' => (bool) $this->active,
            'duration' => $this->duration,
            'orientation' => $this->orientation,
            'images' => ResourceHelper::AppImagesObject($this->images),
            'units' => AppComponentUnitResource::collection($this->units),
            // 'units' => AppComponentUnitResource::collection($this->getUnits($request)),
        ];
    }

    // private function getUnits($request)
    // {
    //     if ($this->id == 2) {
    //         if (!empty($request->headers) && !empty($request->header('X-VERSION')) && ($request->header('X-SOURCE') == 'android_app')) {
    //           return $this->units->where('id','>', 20)->sortBy('order');
    //         }
    //         return $this->units->where('id','<', 20)->sortBy('order');
    //     }
    //     return $this->units->sortBy('order');
    // }
}
