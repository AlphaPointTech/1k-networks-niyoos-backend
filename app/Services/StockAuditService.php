<?php

namespace App\Services;

use App\Services\Service;
use App\Exceptions\ServiceException;
use Illuminate\Http\Request;
use App\Models\StockAudit;
use App\Models\StockAuditItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StockAuditService extends Service
{
    private function processData(Request $request, StockAudit $audit)
    {
        $audit->store_id = $request->store_id;
        $audit->start_at = Carbon::now();
        return $audit;
    }

    public function create(Request $request)
    {
        $existingAudit = StockAudit::whereNull('ended_at')->where('store_id', $request->store_id)->first();
        if (!empty($existingAudit)) {
            throw new ServiceException("Cannot start new audit. Please close previous audits first");
        }

        $audit = $this->processData($request, new StockAudit());
        $audit->save();
        return $audit;
    }

    public function update($request)
    {
        $audit = DB::transaction(function () use ($request) {
            $audit = StockAudit::active()->where('store_id', $request->store_id)->first();
            if (empty($audit)) {
                throw new ServiceException("Audit not started. Please contact administrator.");
            }
            $audit->ended_at = Carbon::now();
            $audit->save();
            return $audit;
        });
        return $audit;
    }

    public function addItem($request)
    {
        $audit = StockAudit::active()->where('store_id', $request->store_id)->first();
        if (empty($audit)) {
            throw new ServiceException("Audit not started. Please contact administrator.");
        }
        $item = DB::transaction(function () use ($request, $audit) {
            $item = $this->processItemData($request, $audit, new StockAuditItem());
            $item->save();
            return $item;
        });
        return $item;
    }

    private function processItemData(Request $request, $audit, StockAuditItem $item)
    {
        if (!empty($request->product_type) && $request->product_type == 'requested') {
          $item->product_request_id = $request->product_id;
        }
        else if (!empty($request->product_id)) {
          $item->product_id = $request->product_id;
        }
        if (!empty($request->unit_cost_price)) {
          $item->unit_cost_price = $request->unit_cost_price;
        }
        if (!empty($request->units_in_outer)) {
          $item->units_in_outer = $request->units_in_outer;
        }
        if (!empty($request->units_in_case)) {
          $item->units_in_case = $request->units_in_case;
        }
        if (!empty($request->include_in_next_order)) {
            $item->include_in_next_order = ($request->include_in_next_order == 'true') ? 1 : 0;
        }
        if (!empty($request->selling_price)) {
            $item->selling_price = $request->selling_price;
        }
        if (!empty($request->shelf_quantity)) {
            $item->shelf_quantity = $request->shelf_quantity;
        }
        if (!empty($request->shelf_reference)) {
            $item->shelf_reference = $request->shelf_reference;
        }
        $item->agent_id = $request->agent_id;
        $item->quantity = $request->stock;
        $item->stock_audit_id = $audit->id;
        return $item;
    }
}
