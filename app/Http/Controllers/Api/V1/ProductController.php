<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ProductResource;
use App\Models\Product;
use App\Http\Requests\Api\V1\ProductRequest;
use App\Modules\Brainiac\RuleEngine;
use Illuminate\Database\Eloquent\Collection;
use App\Models\PosLog;

class ProductController extends Controller
{
    public function index(ProductRequest $request)
    {
        $perPage = $request->per_page ?? 50;
        $timestamp = $request->timestamp;
        $storeId = $request->store_id;

        $productQuery = Product::with('brand', 'category', 'taxGroup.taxes', 'fastTags','tags')
            ->withInventory($storeId)
            ->withProductStore($storeId)
            ->storeFilter($storeId);
        $posLog = PosLog::where('store_id', $storeId)->first();
        $lastUpgradedAtTimestamp = strtotime($posLog->upgraded_at);
        if (!empty($timestamp) && ($timestamp >= $lastUpgradedAtTimestamp) ) {
            $productQuery->where(\DB::raw('UNIX_TIMESTAMP(updated_at)'), '>=', $timestamp);
        }

        $products = $productQuery->orderBy('updated_at','asc')->paginate($perPage);
        $params = ['store_id' => $storeId, 'customer_id' => null];
        RuleEngine::processProductsPricing(new Collection($products->items()), $params);

        $lastUpatedProduct = Product::orderBy('updated_at','desc')->first();
        $lastUpdatedAtTimestamp = max(strtotime($lastUpatedProduct->updated_at), $lastUpgradedAtTimestamp);

        return ProductResource::collection($products)->additional(['last_updated_at' => $lastUpdatedAtTimestamp]);
    }
}
