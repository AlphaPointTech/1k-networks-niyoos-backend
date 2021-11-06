<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Store;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NiyotailInventoryUpdateRequest;
use Illuminate\Support\Facades\DB;


class NiyotailRequestController extends Controller
{
    public function updateInventory(NiyotailInventoryUpdateRequest $request)
    {
        $store = Store::where('branding', $request->store_id)->first();

        foreach($request->products as $product) {
            $product_id = DB::table('product_vendor')->where('vendor_product_identifier', $product->product_id)->first()->pluck('product_id');

            $inventoryCreateRequest = new Request();

            $inventoryCreateRequest->merge([
                'product_id' => $product_id,
                'stock' => $product->quantity,
                'store_id' => $store->id,
                'nt_order_id' => $request->order_id,
            ]);

            (new InventoryService)->create($inventoryCreateRequest);
        }

        return response()->json(['ok' => true]);
    }
}
