<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Customer\CustomerResource;
use App\Models\Customer;
use App\Models\LoyaltyPoint;

use App\Http\Requests\Api\V1\CustomerRequest;
use App\Services\LoyaltyPointService;
use App\Helpers\RewardPointsHelper;
use Illuminate\Support\Facades\Log;


class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 50;
        $timestamp = $request->timestamp;

        $customerQuery = Customer::where('chain_id', 1)
            ->storeFilter($request->store_id);

        if(!empty($timestamp)){
            $customerQuery->where(\DB::raw('UNIX_TIMESTAMP(updated_at)'), '>=', $timestamp);
        }

        $customers = $customerQuery->paginate($perPage);
        return CustomerResource::collection($customers);
    }

    public function getPoints(CustomerRequest $request)
    {
        $customer = Customer::where('mobile', $request->mobile)->with('pointsDetail')->first();
        if (empty($customer)) {
          return response()->json(['message' => 'Customer not found.'], 422);
        }

        $points = 0;

        if ($customer->pointsDetail){
            $points = $customer->pointsDetail->earned - ($customer->pointsDetail->redeemed + $customer->pointsDetail->expired);
        }

        $pointsRedeemable = floor($points* 0.5);
        $pointValue = ($points >= 100) ? ($pointsRedeemable / 4) : 0;

        return response()->json(['points' => $points, 'value' => $pointValue, 'redeemable' => $pointsRedeemable]);
    }

    public function lockPoints(CustomerRequest $request, LoyaltyPointService $service)
    {
        $customer = Customer::where('mobile', $request->mobile)->with('pointsDetail')->first();
        if (empty($customer)) {
            return response()->json(['message' => 'Customer not found.'], 422);
        }

        $points = 0;

        if ($customer->pointsDetail){
            $points = $customer->pointsDetail->earned - ($customer->pointsDetail->redeemed + $customer->pointsDetail->expired);
        }

        $pointsRedeemable = floor($points* 0.5);
        $pointValue = ($points >= 100) ? ($pointsRedeemable / 4) : 0;

        if ((int) $request->value <= $pointValue && (int) $request->points <= $pointsRedeemable){
            $request->customer_id = $customer->id;
            $request->description = "Against upcoming PoS order";
            $request->type = LoyaltyPoint::TYPE_REDEEMED;
            $request->status = LoyaltyPoint::STATUS_LOCKED;

            return $service->create($request);
        }
        else{
            return response()->json(['message' => "Invalid data passed. Please try again."], 422);
        }
    }

    public function unlockPoints(CustomerRequest $request, LoyaltyPointService $service)
    {
        $customer = Customer::where('mobile', $request->mobile)->with('pointsDetail')->first();
        if (empty($customer)) {
            return response()->json(['message' => 'Customer not found.'], 422);
        }

        $loyaltyPointTransaction = $service->getTransaction($request->loyalty_point_transaction_id);

        if ($loyaltyPointTransaction !== null){
            return $service->delete($loyaltyPointTransaction);
        }
        else{
            return response()->json(['message' => "Transaction not found."], 422);
        }
    }

}
