<?php

namespace App\Http\Resources\Api\Customer\V1;

use App\Helpers\ResourceHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class AppComponentUnitResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->unitable->id,
            'type' => $this->unitable->getTable(),
            'order' => $this->order,
            'deeplink' => $this->getDeeplink($request),//$this->deeplink,
            // 'active' => (bool) $this->active,
            'unit_object' => new AppObjectResource($this->unitable),
            'images' => ResourceHelper::AppImagesObject($this->images),
            'ratio' => $this->getRatio($this),
            'width' => $this->width,
        ];
    }

    private function getDeeplink($request)
    {
        if ($this->id == 52) {
            if (!empty($request->headers) && !empty($request->header('X-VERSION')) && ($request->header('X-VERSION') >= 12301)) {
              return $this->deeplink;
            }
            return null;
        }
        return $this->deeplink;
    }
        
    private function getRatio($request)
    {
        if (!empty ($request->ratio_x) && !empty ($request->ratio_y)) {
            return round($request->ratio_x/$request->ratio_y, 2);
        }

        return 0;
    }
}
