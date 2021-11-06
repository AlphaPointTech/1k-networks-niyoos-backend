<?php

namespace App\Http\Controllers\Api\Agent\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Store;
use App\Models\Product;
use App\Models\ProductRequest;
use App\Models\TaxGroup;
use App\Http\Requests\Api\Agent\V1\Search\StoreSearchRequest;
use App\Http\Requests\Api\Agent\V1\Search\SearchRequest;
use App\Http\Resources\Api\Agent\V1\ProductResource;
use App\Http\Resources\Api\Agent\V1\ProductRequestResource;
use App\Http\Resources\Api\Agent\V1\StoreResource;
use App\Http\Resources\Api\Agent\V1\BrandResource;
use App\Http\Resources\Api\Agent\V1\CategoryResource;
use App\Http\Resources\Api\Agent\V1\TaxGroupResource;

class SearchController extends Controller
{
    public function products(SearchRequest $request)
    {
          $term = $request->keyword;
          $term = $this->sanitize($term);
          $term = $this->escapeTerm($term);
          $products = Product::active()->where("name", "like", "%$term%")
              ->orWhere("barcode", "like", "%$term%")
              ->with('brand', 'category', 'inventories')
              ->limit(25)->get();

          $productRequests = ProductRequest::where('status', ProductRequest::STATUS_PENDING)
              ->where('store_id', $request->store_id)
      	      ->where('status', 'pending')
      	      ->where(function($q) use ($term) {
                    	$q->where("name", "like", "%$term%")
                    	  ->orWhere("barcode", "like", "%$term%");
	            })
              ->with('brand', 'category')
              ->limit(10)->get();

          $data = ['products' => ProductResource::collection($products), 'product_requests' => ProductRequestResource::collection($productRequests)];
          return response()->json(['data' => $data]);
    }

    public function stores(StoreSearchRequest $request)
    {
        $storeQuery = Store::active()->with('chain');
        if ($request->has('keyword')) {
            $term = $request->keyword;
            $term = $this->sanitize($term);
            $term = $this->escapeTerm($term);
            $storeQuery->where("name", "like", "%$term%")->orWhere('id', $term);
            if (is_numeric($term) && strlen($term) >= 4) {
                $storeQuery->orWhere('mobile', 'like', "%$term%");
            }
        }
        // if ($request->has('latitude') && $request->has('longitude')) {
        //     $storeQuery->where(function($subQuery) use($request) {
        //       $subQuery->whereDistance($request->latitude, $request->longitude, 5)
        //             ->orWhereNull('lat')->orWhereNull('lng');
        //     });
        // }
        // $stores = $storeQuery->orderByRaw('ISNULL(lat), ISNULL(lng)')->limit(10)->get();
        $stores =  $storeQuery->limit(10)->get();
        return StoreResource::collection($stores);
    }

    public function brands(SearchRequest $request)
    {
        $term = $request->keyword;
        $term = $this->sanitize($term);
        $term = $this->escapeTerm($term);

        $brands = Brand::where("name", "like", "%$term%")->limit(10)->get();
        return BrandResource::collection($brands);
    }

    public function categories(SearchRequest $request)
    {
        $term = $request->keyword;
        $term = $this->sanitize($term);
        $term = $this->escapeTerm($term);

        $brands = Category::where("name", "like", "%$term%")->limit(10)->get();
        return CategoryResource::collection($brands);
    }

    public function taxes(SearchRequest $request)
    {
        $term = $request->keyword;
        $term = $this->sanitize($term);
        $term = $this->escapeTerm($term);

        $brands = TaxGroup::where("name", "like", "%$term%")->limit(10)->get();
        return TaxGroupResource::collection($brands);
    }

    public function allStores(Request $request)
    {
        $stores = Store::active()->with('chain')
                  ->whereHas('audits', function($q) {
                    $q->active();
                  })
                  ->get();
        return StoreResource::collection($stores);
    }

    private function sanitize($term)
    {
        return trim($term);
    }

    public function escapeTerm($input)
    {
        $pattern = '/(\+|-|&&|\|\||!|\(|\)|\{|}|\[|]|\^|"|~|\*|\?|:|\/|\\\)/';
        return preg_replace($pattern, '\\\$1', $input);
    }

    public function racks(SearchRequest $request)
    {
          $term = $request->keyword;
          $term = $this->sanitize($term);
          $term = $this->escapeTerm($term);

          $racks = \DB::select(\DB::raw("select id, reference from niyoweb.warehouse_racks where reference like '%$term%'"));
          return response()->json(['data' => $racks]);
    }
}
