<?php

namespace App\Http\Controllers\Api\Agent\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductRequest;
use App\Models\ProductStore;
use App\Models\StockAudit;
use App\Services\ProductRequestService;
use App\Services\InventoryService;
use App\Services\StockAuditService;
use App\Http\Requests\Api\Agent\V1\ProductCreateRequest;
use App\Http\Requests\Api\Agent\V1\InventoryUpdateRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\Api\Agent\V1\ProductRequestResource;
use App\Http\Resources\Api\Agent\V1\ProductResource;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::active()->get()->toArray();
        return $products;
    }

    public function requestProduct(ProductCreateRequest $request, ProductRequestService $service, StockAuditService $auditService)
    {
        $agent = Auth::guard('agent')->user();
        $request->merge(['agent_id' => $agent->id]);
        $product = $service->create($request);
        $request->merge(['product_id' => $product->id, 'product_type' => 'requested']);
        $item = $auditService->addItem($request);
        return new ProductRequestResource($product);
    }

    public function updateStock(InventoryUpdateRequest $request, StockAuditService $service)
    {
        $agent = Auth::guard('agent')->user();
        $request->merge(['agent_id' => $agent->id]);
        $request->merge(['user_id' => $agent->id]);
        if ($request->has('product_type') && $request->product_type == 'requested') {
            // $service->updateStock($request);
            $item = $service->addItem($request);
            $product = ProductRequest::where('id', $request->product_id)->where('store_id', $request->store_id)->where('status', 'pending')->first();
            return new ProductRequestResource($product);
        } else {
            // $inventoryService->create($request);
            $item = $service->addItem($request);
            $product = Product::with('inventories')->where('id', $request->product_id)->first();
            $this->checkAndEnableForStore($request);
            return new ProductResource($product);
        }
    }

    private function checkAndEnableForStore($request)
    {
        $productStore = ProductStore::where('store_id', $request->store_id)->where('product_id', $request->product_id)->first();
        if (empty($productStore)) {
          $toEnableProduct = Product::active()->where('id', $request->product_id)->first();
          if (!empty($toEnableProduct)) {
              $data[$request->store_id] = [
                  'price' => !empty($request->selling_price) ? $request->selling_price : $toEnableProduct->price,
                  'status' => 1
              ];
              $toEnableProduct->stores()->attach($data);
          }
        } else if($productStore->status == 0) {
          $query = "update product_store set status = 1";
          $wherequery = " where product_id=$productStore->product_id and store_id=$productStore->store_id";
          if (!empty($request->selling_price)) {
              $query .= " , price = $request->selling_price";
          }
          $query .= $wherequery;
          DB::transaction(function () use ($query) {
              DB::statement($query);
          });
        }
    }


    public function timeline(Request $request)
    {
        $stockAudit = StockAudit::active()->where('store_id', $request->store_id)->first();
        if (empty($stockAudit)) {
            return response()->json(['message' => 'Audit for this store is not yet activated!']);
        }
        if ($request->has('product_id')) {
          $auditItems = $stockAudit->items->where('product_id', $request->product_id)->sortByDesc('id');
        } else if ($request->has('product_request_id')) {
          $auditItems = $stockAudit->items->where('product_request_id', $request->product_request_id)->sortByDesc('id');
        }

        $response = [];
        foreach($auditItems as $auditItem) {
            $date = Carbon::parse($auditItem->created_at)->setTimeZone('Asia/Kolkata')->toDateString();
            $time = Carbon::parse($auditItem->created_at)->setTimeZone('Asia/Kolkata')->format('H:i');
            $itemResponse['title'] = 'Audited '.$auditItem->quantity.' pcs';
            $itemResponse['description'] = 'Audited By: '.ucwords($auditItem->agent->name).' '.$date;
            $itemResponse['time'] = $time;
            $response[]=$itemResponse;
        }
        return response()->json(['data' => $response]);
    }
}
