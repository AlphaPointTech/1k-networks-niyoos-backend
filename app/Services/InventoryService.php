<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Services\Service;
use App\Exceptions\ServiceException;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\StockAuditMeta;
use App\Models\User;
use App\Helpers\Inventory\Actions\InitAction;
use App\Helpers\Inventory\Actions\WriteOff;

class InventoryService extends Service
{
    private function processData(Request $request, Inventory $inventory)
    {
        $inventory->product_id = $request->product_id;
        $inventory->store_id = $request->store_id;
        $inventory->quantity = $request->stock;
        if ($request->stock > 0) {
            if (!$request->has('batch_number') && $request->has('agent_id')) {
              $inventory->batch_number = date('Y-m-d').'-'.time().'-VLD-AGNT000'.$request->agent_id;
            }
        }
        $inventory->user_id = $request->user_id;

        if (!$request->has('batch_number') && $request->has('nt_order_id')) {
          if ($request->has('nt_shipment_id')) {
            $inventory->batch_number = date('Y-m-d').'-INIT-NT_OD_'.$request->nt_order_id.'-NT_SH_'.$request->nt_shipment_id.'-'.$request->product_id;
          } else {
            $inventory->batch_number = date('Y-m-d').'-INIT-NT-'.$request->nt_order_id.'-'.$request->product_id;
          }
          $user = User::where('email', 'bot@1knetworks.com')->first();
          $inventory->user_id = $user->id;
        }

        return $inventory;
    }

    public function create(Request $request)
    {
        $inventory = Inventory::where('store_id', $request->store_id)->where('product_id', $request->product_id)
                      ->where('batch_number', 'like', "%-INIT-NT_OD_$request->nt_order_id-NT_SH_$request->nt_shipment_id%")->first();
        if (!empty($inventory)) {
          //Inventory already exists. return
          return ;
        }
        $inventory = DB::transaction(function () use ($request) {
            $inventory = $this->processData($request, new Inventory());
            $inventory->save();

            $this->createStockMeta($request, $inventory);
            (new InitAction($inventory, $request->stock))->commit();

            return $inventory;
          });

          return $inventory;
    }

    public function createOrUpdate(Request $request)
    {
        $expiryDate = empty($request->expiry_date) ? null:Carbon::parse($request->expiry_date)->toDateString();
        $inventoryToUpdate = $request->quantity;

        $inventory = Inventory::firstOrNew([
            'product_id' => $request->product_id,
            'store_id' => $request->store_id,
            'batch_number' => $request->batch_number,
            'expiry_date' => $expiryDate
        ]);
        $inventory->quantity += $inventoryToUpdate;
        $inventory->status = $request->has('status') ? $request->status : 1;
        $inventory->user_id = $request->has('user_id') ? $request->user_id : 1;
        $inventory->save();

        (new InitAction($inventory, $inventoryToUpdate))->commit();

        return $inventory;
    }

    public function decreaseVendorInventory(Request $request, $user)
    {
        $inventory = Inventory::where('store_id', $request->store_id)->where('product_id', $request->product_id)
                      ->where('batch_number', 'like', "%-INIT-NT_OD_$request->nt_order_id-NT_SH_$request->nt_shipment_id%")->first();
        if(!empty($inventory)) {
          (new WriteOff($inventory, $request->stock, $request->remarks, $user, $request->all()))->commit();
        }
    }

    private function createStockMeta($request, $inventory)
    {
        if (!empty($request->unit_cost_price)) {
          $inventory->unit_cost_price = $request->unit_cost_price;
          $inventory->save();
        }
        $stockMeta = null;
        if (!empty($request->include_in_next_order)) {
            $stockMeta = empty($stockMeta) ? new StockAuditMeta() : $stockMeta;
            $stockMeta->include_in_next_order = ($request->include_in_next_order == 'true') ? 1 : 0;
        }
        if (!empty($request->selling_price)) {
            $stockMeta = empty($stockMeta) ? new StockAuditMeta() : $stockMeta;
            $stockMeta->selling_price = $request->selling_price;
        }
        if (!empty($request->shelf_quantity)) {
            $stockMeta = empty($stockMeta) ? new StockAuditMeta() : $stockMeta;
            $stockMeta->shelf_quantity = $request->shelf_quantity;
        }
        if (!empty($request->shelf_reference)) {
            $stockMeta = empty($stockMeta) ? new StockAuditMeta() : $stockMeta;
            $stockMeta->shelf_reference = $request->shelf_reference;
        }
        if (!empty($request->units_in_outer)) {
            $stockMeta = empty($stockMeta) ? new StockAuditMeta() : $stockMeta;
            $stockMeta->units_in_outer = $request->units_in_outer;
        }
        if (!empty($request->units_in_case)) {
            $stockMeta = empty($stockMeta) ? new StockAuditMeta() : $stockMeta;
            $stockMeta->units_in_case = $request->units_in_case;
        }
        if (!empty($stockMeta)) {
            $stockMeta->inventory()->associate($inventory);
            $stockMeta->save();
        }
    }
}
