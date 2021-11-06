<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Http\Resources\Api\Customer\V1\BrandResource;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        // $brands = Brand::withCount('products')->has('products', '>' , 0)->orderBy('products_count', 'desc')->paginate(25);
        $storeID = $request->store_id;
        $brands = Brand::withCount(['products' => function($q) use ($storeID) {
                        $q->active()->activeStoreFilter($storeID);
                      }])
                      ->whereHas('products', function ($query) use($storeID) {
                          $query->active()->activeStoreFilter($storeID);
                      })
                      ->having('products_count', '>' , 0)
                      // ->orderBy('products_count', 'desc')
                      ->orderBy('name')
                      ->paginate(25);
        return BrandResource::collection($brands);
    }
}
