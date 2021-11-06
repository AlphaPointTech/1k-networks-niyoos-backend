<?php

namespace App\Services;

use App\Models\ProductRequestImage;
use App\Exceptions\ServiceException;
use Illuminate\Http\Request;
use App\Models\ProductRequest;
use Illuminate\Support\Facades\DB;

class ProductRequestService extends Service
{
    private function processData(Request $request, ProductRequest $product)
    {
        $product->name = $request->name;
        $product->store_id = $request->store_id;
        $product->description = $request->description;
        $product->mrp = $request->mrp;
        $product->stock = $request->stock;
        $product->hsn_sac_code = $request->hsn_sac_code;
        $product->uom = $request->uom;
        $product->barcode = $request->barcode;
        $product->color = $request->color;
        $product->status = $request->status;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        if ($request->has('tax_class_id')) {
          $product->tax_group_id = $request->tax_class_id;
        }
        if ($request->has('agent_id')) {
          $product->agent_id = $request->agent_id;
        }
        if ($request->has('marketer_name')) {
            $product->marketer = $request->marketer_name;
        }
        return $product;
    }

    public function create(Request $request)
    {
        $request->merge(['status' => ProductRequest::STATUS_PENDING]);
        $product = DB::transaction(function () use ($request) {
            $product = $this->processData($request, new ProductRequest());
            $product = $this->updateStockMeta($request, $product);
            $product->save();
            if($request->has('images')){
                $this->addImages($request, $product);
            }
            return $product->refresh();
        });
        return $product;
    }

    public function update($request)
    {
        $product = DB::transaction(function () use ($request) {
            $product = ProductRequest::where('id', $request->id)->where('status', ProductRequest::STATUS_PENDING)->where('store_id', $request->store_id)->first();
            if (empty($product)) {
                throw new ServiceException("Product not found or already approved");
            }

            $product = $this->processData($request, $product);
            $product = $this->updateStockMeta($request, $product);

            $product->save();
            if($request->has('images')){
                $this->addImages($request, $product);
            }
            return $product;
        });
        return $product;
    }

    public function addImages( Request $request, ProductRequest $productRequest)
    {
        $images = collect([]);
        foreach ($request->images as $image){
            $productRequestImage = new ProductRequestImage();
            $productRequestImage->product_request_id = $productRequest->id;
            $productRequestImage->image = basename($image->store("media/productrequests/$productRequest->id", 'public'));
            $images->push($productRequestImage);
        }
        $productRequest->images()->saveMany($images);
    }

    public function updateStock($request)
    {
        $product = DB::transaction(function () use ($request) {
            $product = ProductRequest::where('id', $request->product_id)->where('store_id', $request->store_id)->where('status', ProductRequest::STATUS_PENDING)->first();
            if (empty($product)) {
                throw new ServiceException("Product not found or already approved");
            }

            $product->stock += $request->stock;
            $product = $this->updateStockMeta($request, $product);

            $product->save();
            return $product;
        });
        return $product;
    }

    private function updateStockMeta($request, $product)
    {
        if (!empty($request->unit_cost_price)) {
          $product->unit_cost_price = $request->unit_cost_price;
        }

        if (!empty($request->units_in_outer)) {
          $product->units_in_outer = $request->units_in_outer;
        }

        if (!empty($request->units_in_case)) {
          $product->units_in_case = $request->units_in_case;
        }

        if (!empty($request->include_in_next_order)) {
            $product->include_in_next_order = ($request->include_in_next_order == 'true') ? 1 : 0;
        }
        if (!empty($request->selling_price)) {
            $product->selling_price = $request->selling_price;
        }
        if (!empty($request->shelf_quantity)) {
            $product->shelf_quantity = $request->shelf_quantity;
        }
        if (!empty($request->shelf_reference)) {
            $product->shelf_reference = $request->shelf_reference;
        }
        return $product;
    }
}
