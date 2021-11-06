<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\OrderPayment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Referral;
use App\Models\Store;
use App\Http\Requests\Api\V1\DashboardRequest;

class DashboardController extends Controller
{
    public function stats(DashboardRequest $request)
    {
        if(empty($request->fromDate)) {
            $fromDate = Carbon::now()->startOfDay();
            $toDate = Carbon::now()->endOfDay();
        }
        else {
            $fromDate = Carbon::createFromTimestamp($request->fromDate)->setTimezone('Asia/Kolkata')->format('Y-m-d 00:00:00');
            $toDate = Carbon::createFromTimestamp($request->toDate)->setTimezone('Asia/Kolkata')->format('Y-m-d 23:59:59');
        }

        //Orders & Distinct Customers
        $orders = Order::getStoreOrdersByInterval($request->store_id, $fromDate, $toDate);
        $sale = $orders->sum('total');
        $discount = $orders->sum('discount');
        $orderCount = $orders->count();
        $customers = $orders->whereNotNull('customer_id')->unique('customer_id')->count();
        $appOrders = Order::getAppOrdersByInterval($request->store_id, $fromDate, $toDate);
        $appOrdersCount = $appOrders->count();
        $appOrdersSale = $appOrders->where('status', 'fulfilled')->sum('total');

        //Payments
        $payments = OrderPayment::getCompletedPaymentsByStore($request->store_id, $fromDate, $toDate);
        $onlinePaymentsSum = $payments->where('method', OrderPayment::METHOD_ONLINE)->sum('value');
        $loyaltyPaymentsSum = $payments->where('method', OrderPayment::METHOD_POINTS)->sum('value');

        //Referrals
        $referralCountByStore = 0;
        $storeReferralCode = Store::find($request->store_id)->referral_code;
        if (!empty($storeReferralCode)){
            $referralCountByStore = Referral::where('referral_code', $storeReferralCode)->whereBetween('created_at', [$fromDate, $toDate])->count();
        }

        return response()->json([
            'sale' => $sale,
            'discount' => $discount,
            'order_count' => $orderCount,
            'customers' => $customers,
            'app_orders' => $appOrdersCount,
            'app_orders_sale' => $appOrdersSale,
            'store_referrals' => $referralCountByStore,
            'online_payments' => $onlinePaymentsSum,
            'loyalty_payments' => $loyaltyPaymentsSum,
        ]);
    }
}
