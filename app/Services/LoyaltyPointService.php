<?php

namespace App\Services;

use Carbon\Carbon;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

use App\Models\LoyaltyPoint;
use App\Models\LoyaltyPointSummary;
use App\Http\Requests\Api\Customer\V1\LoyaltyPointRequest;

class LoyaltyPointService extends Service
{
    public function getPoints($customer_id)
    {
        $loyaltyPoints = LoyaltyPoint::where('customer_id', $customer_id)->get();

        $loyaltyPointSummary  = [];
        if (!empty($loyaltyPoints)) {
          $loyaltyPointSummary['total']   = 0;
          $loyaltyPointSummary['valid']   = $loyaltyPoints->where('type', LoyaltyPoint::TYPE_EARNED)->sum('points') - $loyaltyPoints->where('type', LoyaltyPoint::TYPE_REDEEMED)->sum('points') - $loyaltyPoints->where('type', LoyaltyPoint::TYPE_EXPIRED)->sum('points');
          $loyaltyPointSummary['redeemed']  = $loyaltyPoints->where('type', LoyaltyPoint::TYPE_REDEEMED)->sum('points');
          $loyaltyPointSummary['expired']  = $loyaltyPoints->where('type', LoyaltyPoint::TYPE_EXPIRED)->sum('points');
        }

        if(empty($loyaltyPointSummary)) {
          $loyaltyPointSummary['total']   = 0;
          $loyaltyPointSummary['valid']   = 0;
          $loyaltyPointSummary['redeemed']  = 0;
          $loyaltyPointSummary['expired']  = 0;
        }

        return $loyaltyPointSummary;
    }

    public function getTransactions($customer_id)
    {
        $history = LoyaltyPoint::where('customer_id',$customer_id)->orderBy('created_at', 'desc')->get();
        return $history;
    }

    public function getTransaction($id)
    {
        $transaction = LoyaltyPoint::where('id', $id)->first();
        return $transaction;
    }

    public function create($request)
    {
        return DB::transaction(function () use ($request) {
            $loyalty = new LoyaltyPoint();
            $loyalty = $this->processData($request, $loyalty);
            $loyalty->save();
            return $loyalty;
        });
    }

    public function processData($request, $loyalty)
    {
        $loyalty->customer_id = $request->customer_id;
        $loyalty->points = $request->points;
        $loyalty->description = $request->description;
        $loyalty->type = $request->type;
        if ($request->ref_type) {
            $loyalty->ref_type = $request->ref_type;
        }
        if ($request->ref_id) {
            $loyalty->ref_id = $request->ref_id;
        }
        if ($request->order_id) {
          $loyalty->order_id = $request->order_id;
        }
        if ($request->valid_from) {
          $loyalty->valid_from = $request->valid_from;
        }
        if ($request->valid_to) {
          $loyalty->valid_to = $request->valid_to;
        }
        if ($request->status) {
          $loyalty->status = $request->status;
        }
        return $loyalty;
    }
}
