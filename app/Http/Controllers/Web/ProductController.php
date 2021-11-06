<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Product\StoreRequest;
use App\Http\Requests\Web\Product\UpdateRequest;
use App\Models\CommissionTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Grids\ProductGrid;
use App\Models\Product;
use App\Models\Store;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $grid = ProductGrid::get();
        if ($request->ajax()) {
            return $grid;
        }

        return view('web.product.index', [
            'grid' => $grid
        ]);
    }

    public function create(Request $request)
    {
        $stores = Store::get();
        return view('web.product.form', compact('stores'));
    }

    public function edit($id, Request $request)
    {
        $product = Product::with('stores','taxGroup','fastTags', 'commissionTags')
            ->with('inventories')
            ->findOrFail($id);
        $stores = Store::get();
        $commissionTag = $product->commissionTags->first();
        $allCommissionTags = CommissionTag::all();
        return view('web.product.form', compact('stores',
            'product',
            'allCommissionTags',
            'commissionTag'
        ));
    }

    public function store(StoreRequest $request, ProductService $service)
    {
        $product = $service->create($request);
        $product['message'] = "Product Created!";
        return response()->json($product);
    }

    public function update(UpdateRequest $request, ProductService $service)
    {
        $product = $service->update($request);
        $product['message'] = "Product Updated!";
        return response()->json($product);
    }

    public function syncNiyotailData(Request $request, ProductService $service)
    {
        Artisan::queue('sync:nt_products', ['last_sync_time' => null]);
        // return $service->syncWithNiyotail($request);
        return response()->json(['success' => true]);
    }
}
