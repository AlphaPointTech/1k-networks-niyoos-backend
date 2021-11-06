<?php

namespace App\Services;

use App\Services\Service;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Api\Customer\V1\RecommendationRequest;
use App\Models\Product;

class RecommendationService extends Service
{
    public function recommendProducts(RecommendationRequest $request)
    {

        $recommendations =  $this->topSellingProducts($request->store_id);        
        return $recommendations;
    }

    public function recommendBrands(RecommendationRequest $request)
    {
        $recommendations =             $this->topSellingBrands($request->store_id);
        return $recommendations;
    }

    public function recommendCategories(RecommendationRequest $request)
    {
        $recommendations =             $this->topSellingCategories($request->store_id);
        return $recommendations;
    }

    public function topSellingProducts($store_id)
    {
		$products    =  Product::selectRaw('products.*, COALESCE(sum(order_items.quantity),0) total')
									->with('brand', 'taxGroup', 'category')
									->leftJoin('product_store','products.id','=','product_store.product_id')
									->leftJoin('order_items','product_store.product_id','=','order_items.product_id')
									->where('product_store.store_id', '=', $store_id)
                                    ->groupBy('products.id')
                                    ->orderBy('total','desc')
                                    ->take(5)
                                    ->get();
        return $products;
    }

    public function topSellingBrands($store_id)
    {
        $brands    =  DB::table('order_items')
									->selectRaw('brands.*, COALESCE(sum(order_items.quantity),0) total')
									->leftJoin('products','products.id','=','order_items.product_id')
                                    ->leftJoin('brands','brands.id','=','products.brand_id')
									->leftJoin('product_store','order_items.product_id','=','product_store.product_id')
									->where('product_store.store_id', '=', $store_id)
                                    ->groupBy('order_items.product_id')
                                    ->orderBy('total','desc')
                                    ->take(5)
                                    ->get();
        return $brands;
    }


    public function topSellingCategories($store_id)
    {
        $categories    =  DB::table('order_items')
									->selectRaw('categories.*, COALESCE(sum(order_items.quantity),0) total')
									->leftJoin('products','products.id','=','order_items.product_id')
                                    ->leftJoin('categories','categories.id','=','products.category_id')
									->leftJoin('product_store','order_items.product_id','=','product_store.product_id')
									->where('product_store.store_id', '=', $store_id)
                                    ->groupBy('order_items.product_id')
                                    ->orderBy('total','desc')
                                    ->take(5)
                                    ->get();
        return $categories;
    }
}
