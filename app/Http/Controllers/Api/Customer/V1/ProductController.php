<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Helpers\ProductFilters\FilterHelper;
use App\Helpers\SearchHelper;
use App\Modules\Brainiac\RuleEngine;
use App\Http\Requests\Api\Customer\V1\Product\ListingRequest;
use App\Http\Resources\Api\Customer\V1\ProductListingResource;
use App\Http\Resources\Api\Customer\V1\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    private function getAllBrands($brands)
    {
        $brandIds = [];
        foreach ($brands as $id) {
            $children = Brand::getChildren($id)->pluck('id')->toArray();
            $brandIds = array_merge($brands, $children);
        }

        return $brandIds;
    }

    public function index(ListingRequest $request)
    {
        if ($request->has('brands')) {
            $brandIds = $this->getAllBrands($request->brands);
            $request->merge(['brandIds' => $brandIds]);
        }

        $storeId = $request->store_id;

        $filterHelper = new FilterHelper();
        $filteredProducts = $filterHelper->getFilteredProducts($request);

        $productQuery = Product::whereIn('products.id', $filteredProducts['productIds'])
            ->withProductStore($storeId)->withInventory($storeId)->with('brand', 'category')
            ->selectRaw('products.*');

        $orderByPid = implode(',', $filteredProducts['productIds']);
        if (!empty($orderByPid)) {
            $productQuery = $productQuery->orderByRaw("FIELD(products.id, $orderByPid)");
        }
        $products = $productQuery->get();

        $customer = Auth::guard('customer')->user();
        $params = ['store_id' => $storeId, 'customer_id' => $customer->id];
        RuleEngine::processProductsPricing($products, $params);
        RuleEngine::processProducts($products, $params);

        $productsPaginator = new LengthAwarePaginator($products, $filteredProducts['numFound'], ($filteredProducts['rows'] === 0 ? 1 : $filteredProducts['rows']), $filteredProducts['currentPage'], ['path' => urldecode($request->url())]);

        return ProductListingResource::collection($productsPaginator)->additional([
            'meta' => [
                'filters' => $filteredProducts['filters'],
                'sorts' => Product::getSorts($request)
            ]
        ]);
    }

    public function show(Request $request, $id)
    {
        $storeId =  $request->store_id;
        $products = Product::with('brand', 'category')->where('id', $id)
            ->withProductStore($storeId)->withInventory($storeId)->get();
        abort_if(empty($products) || $products->isEmpty(), 404, "Invalid Product Id");
        $customer = Auth::guard('customer')->user();
        $params = ['store_id' => $storeId, 'customer_id' => $customer->id];
        RuleEngine::processProductsPricing($products, $params);
        RuleEngine::processProducts($products, $params);
        return new ProductResource($products->first());
    }
}
