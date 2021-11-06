<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Services\RecommendationService;
 
use App\Http\Requests\Api\Customer\V1\RecommendationRequest;

use App\Http\Resources\Api\Customer\V1\BrandResource;
use App\Http\Resources\Api\Customer\V1\CategoryResource;
use App\Http\Resources\Api\Customer\V1\RecommendationResource;
use App\Models\AppComponent\AppComponent;
use App\Models\AppComponent\AppComponentUnit;

class RecommendationController extends Controller
{
    public function index(RecommendationRequest $request, RecommendationService $service)
    {
        $customer   =   Auth::guard('customer')->user();
        switch($request->resource_type)
        {
			case 0:
				$products				=	$service->recommendProducts($request);
				$appComponent			=	AppComponent::find(3);
				$units					=	[];
				foreach($products as $key=>$product)
				{
					$unit 				=	new AppComponentUnit;
					$unit->id			=	$key;
					$unit->type			=	'product';
					$unit->order		=	$key;
					$unit->deeplink		=	'';//'niyotail://consumer/appLink/productDetails/'.$product->id;
					$unit->unit_object	=	$product;
					$unit->images		=	$product->image_url;
					$units[]	=	$unit;
				}
				$appComponent->dynoUnits  	=  $units;
				return new RecommendationResource($appComponent);
            break;
            case 1:
                $brands =  $service->recommendBrands($request);
                return BrandResource::collection($brands);

            break;
            case 2:
                $categories =     $service->recommendCategories($request);
                return CategoryResource::collection($categories);

			break;
			
        }
    }
}
