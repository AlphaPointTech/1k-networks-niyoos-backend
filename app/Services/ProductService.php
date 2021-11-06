<?php

namespace App\Services;

// use Illuminate\Support\Facades\App;
// use App\Models\Brand;
// use App\Helpers\Niyotail\Client as NiyotailClient;

use Carbon\Carbon;
use App\Services\Service;
use App\Exceptions\ServiceException;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\ProductStore;
use App\Models\ProductVendor;

class ProductService extends Service
{
    private function processData(Request $request, Product $product, $type = self::TYPE_CREATE)
    {
        $product->name = $request->name;
        $product->barcode = $request->barcode;
        $product->brand_id = $request->brand_id;
        $product->category_id = !empty($request->category_id) ? $request->category_id : 1;
        $product->uom = $request->uom;
        $product->mrp = $request->mrp;
        $product->hsn_sac_code = $request->hsn_sac_code;
        $product->tax_group_id = $request->tax_group_id;
        $product->group_id = $request->group_id;
        $product->description = $request->description;

        if ($type == self::TYPE_CREATE) {
          $product->price = $request->price;
          $product->chain_id = $request->chain_id;
          $product->color = $request->color;
          $product->sku = $request->sku;
          $product->status = $request->status;
        }

        return $product;
    }

    private function processStoreData(Request $request)
    {
        $syncData = array();
        if ($request->filled('stores')) {
            foreach ($request->stores as $row) {
                $syncData[$row['id']] = [
                    'price' => $row['price'],
                    'fast_sale' => $row['fast_sale'] ?? 0,
                    'status' => 1,
                    'preorder' => $row['preorder'] ?? 0,
                ];
            }
        }

        return $syncData;
    }

    private function processVendorData(Request $request, Product $product)
    {
        $syncData = array();
        if ($request->filled('vendor_product_identifier')) {
            $syncData[$product->id] = [
                'vendor_id' => $request->vendor_id,
                'vendor_product_identifier' => $request->vendor_product_identifier,
                'stock_per_item' => $request->stock_per_item ?? 1
            ];
        }

        return $syncData;
    }

    public function create(Request $request)
    {
        $product = $this->processData($request, new Product());
        $product->save();
        $product->fastTags()->sync($request->fast_tags);
        if(!empty($request->commission_tags)) {
            $product->commissionTags()->sync($request->commission_tags);
        } else {
            $product->commissionTags()->detach();
        }
        $this->syncStoreInfo($request, $product);

        $syncData = $this->processVendorData($request, $product);
        !empty($syncData) ? $product->vendors()->sync($syncData) : $product->vendors()->detach();

        return $product;
    }

    public function update($request)
    {
        $product = Product::find($request->id);
        if (empty($product)) {
            throw new ServiceException("Product Not Found");
        }

        $product = $this->processData($request, $product, self::TYPE_UPDATE);
        $product->save();
        $product->fastTags()->sync($request->fast_tags);
        if(!empty($request->commission_tags)) {
            $product->commissionTags()->sync($request->commission_tags);
        } else {
            $product->commissionTags()->detach();
        }
        $this->syncStoreInfo($request, $product);

        // $syncData = $this->processVendorData($request, $product);
        // !empty($syncData) ? $product->vendors()->sync($syncData) : $product->vendors()->detach();

        return $product;
    }

    private function syncStoreInfo($request, $product)
    {
        $syncData = $this->processStoreData($request);
        // dd($syncData);
        //first update all synced stores with status 0
        if($product->exists) {
            $product->stores()->newPivotStatement()->where('product_id', '=', $product->id)->update(['status' => 0]);
        }
        //sync all stores info with status 1 sent on request
        !empty($syncData) ? $product->stores()->syncWithoutDetaching($syncData) : $product->touch();
    }

    public function updateFromSync($request, $product)
    {
        $product = $this->processData($request, $product, self::TYPE_UPDATE);
        $product->save();

        $syncData = $this->processVendorData($request, $product);
        !empty($syncData) ? $product->vendors()->sync($syncData) : $product->vendors()->detach();

        if(!empty($request->commission_tags)) {
            $product->commissionTags()->sync($request->commission_tags);
        } else {
            $product->commissionTags()->detach();
        }

        return $product;
	  }

    public function importPrices(Request $request)
    {
        $product = Product::whereHas('vendors', function($query) use($request) {
                    $query->where('vendor_product_identifier', $request->nt_product_id)->where('vendor_id', 1);
                })->first();

        if (empty($product)) throw new ServiceException("Product doesn't exist !");

        $price = $request->price ?? $product->price;
        $fastSale =  $request->fast_sale ?? 0;

        $data = array(
            'price' => $price,
            'fast_sale' => $fastSale,
            'status' => 1
        );

        //if store_id is present, update price for all stores
        if ($request->filled('store_id')) {
            $productStore = ProductStore::updateOrCreate(
                ['product_id' => $product->id, 'store_id' => $request->store_id],
                $data
            );
            $productStore->save();
        } else {
            //fetch enabled stores & update prices
            ProductStore::where(['product_id' => $product->id, 'status' => 1])->update($data);
        }

        $product->touch();
    }

    // Hide products with no stock
    public static function processProductsToCheckStock($products, $store_id) {
        if(empty($store_id)) return $products;
        $products->loadMissing('inventories');
        return $products->filter(function ($product) use ($store_id) {
            return $product->inventories->where('store_id', $store_id)->sum('quantity') > 0;
        });
    }
}
