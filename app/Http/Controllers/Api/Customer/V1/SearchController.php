<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Helpers\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\V1\SearchRequest;
use App\Http\Resources\Api\Customer\V1\ProductResource;
use App\Services\ProductService;
use App\Modules\Brainiac\RuleEngine;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function products(SearchRequest $request, SearchHelper $helper) {
        $products = $helper->searchProduct($request);
        //$products = ProductService::processProductsToCheckStock($products, $request->store_id);
        $customer = Auth::guard('customer')->user();
        if($products->isNotEmpty()) {
            $params = ['store_id' => $request->store_id, 'customer_id' => $customer->id];
            RuleEngine::processProductsPricing($products, $params);
            RuleEngine::processProducts($products, $params);
        }
        return ProductResource::collection($products);
    }

    public function brands(SearchRequest $request, SearchHelper $helper) {
        return $helper->searchBrand($request->keyword);
    }

    public function categories(SearchRequest $request, SearchHelper $helper) {
        return $helper->searchCategory($request->keyword);
    }
}
