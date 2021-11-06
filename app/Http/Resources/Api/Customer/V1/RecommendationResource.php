<?php

namespace App\Http\Resources\Api\Customer\V1;

use App\Helpers\ResourceHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class RecommendationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
					'id' 			=>	$this->id,
					'name' 			=>	$this->name,
					'type' 			=>	$this->type,
					'rows_count' 	=>	$this->rows_count,
					'columns_count' =>	$this->columns_count,
					'order' 		=>	$this->order,
					'images' 		=>	ResourceHelper::AppImagesObject($this->images),
					'units' 	=>	$this->processUnits($this->dynoUnits),
        ];
	}

	public  function processUnits($units)
	{
		$resArray	=	[];
		foreach($units as $unit)
		{
			$resArray[]	=	new RecommendationUnitResource($unit)	;
		}
		return $resArray;
	}
}
