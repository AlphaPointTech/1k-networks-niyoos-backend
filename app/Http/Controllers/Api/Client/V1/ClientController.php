<?php

namespace App\Http\Controllers\Api\Client\V1;


use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Http\Requests\Api\Client\V1\NiyotailInventoryUpdateRequest;
use App\Models\Store;
use App\Models\ProductStore;
use App\Models\Product;
use App\Models\User;
use App\Services\InventoryService;

class ClientController extends Controller
{
    public function insertInventory(NiyotailInventoryUpdateRequest $request)
    {
        $store = Store::where('branding', $request->store_id)->first();

        foreach($request->products as $product) {
            $productVendor = DB::table('product_vendor')->where('vendor_product_identifier', $product['product_id'])->first();
            if (empty($productVendor)) {
                continue;
            }

            $product_id = $productVendor->product_id;
            $inventoryCreateRequest = new Request();

            $inventoryCreateRequest->merge([
                'product_id' => $product_id,
                'stock' => $product['quantity'],
                'store_id' => $store->id,
                'nt_order_id' => $request->order_id,
                'nt_shipment_id' => $request->shipment_id,
                'user_id' => 1,
            ]);

            (new InventoryService)->create($inventoryCreateRequest);

            $productStore = ProductStore::where('store_id', $store->id)->where('product_id', $product_id)->first();
            if (empty($productStore)) {
              $toEnableProduct = Product::active()->where('id', $product_id)->first();
              if (!empty($toEnableProduct)) {
                  $data[$store->id] = [
                      'price' => $toEnableProduct->price,
                      'status' => 1
                  ];
                  $toEnableProduct->stores()->attach($data);
              }
            } else if($productStore->status == 0) {
              DB::transaction(function () use ($productStore) {
                  DB::statement("update product_store set status = 1 where product_id=$productStore->product_id and store_id=$productStore->store_id");
              });
            }
        }

        return response()->json(['ok' => true]);
    }

    public function decreaseInventory(NiyotailInventoryUpdateRequest $request)
    {
        $store = Store::where('branding', $request->store_id)->first();

        $user = User::where('email', 'bot@1knetworks.com')->first();

        foreach($request->products as $product) {
            $productVendor = DB::table('product_vendor')->where('vendor_product_identifier', $product['product_id'])->first();
            if (empty($productVendor)) {
                continue;
            }

            $product_id = $productVendor->product_id;
            $inventoryRemoveRequest = new Request();

            $inventoryRemoveRequest->merge([
                'product_id' => $product_id,
                'stock' => $product['quantity'],
                'store_id' => $store->id,
                'nt_order_id' => $request->order_id,
                'nt_shipment_id' => $request->shipment_id,
                'remarks' => $request->reason,
            ]);

            (new InventoryService)->decreaseVendorInventory($inventoryRemoveRequest, $user);
        }

        return response()->json(['ok' => true]);
    }
}
