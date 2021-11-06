<?php

namespace App\Http\Resources\Api\Customer\V1;

use App\Helpers\ResourceHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class RecommendationUnitResource extends JsonResource
{
    public function toArray($request)
    {
        return [
				'id'			=>	$this->id,
				'type'			=>	$this->getTable(),
				'order'			=>	$this->order,
				'deeplink'		=>	$this->deeplink,
				'unit_object' 	=>	new AppObjectResource($this->unit_object),
			//	'images' 		=>	ResourceHelper::AppImagesObject($this->images),
        ];
    }
}
