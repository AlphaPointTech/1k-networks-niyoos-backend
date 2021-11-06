<?php


namespace App\Services\Stats;


use App\Helpers\Utils\StartEndDateUtility;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class StoreStatsService
{
    public function getTopStoresStats(Request $request)
    {
        $startDate = StartEndDateUtility::getFormattedStartDate($request->get('start_date'));
        $endDate = StartEndDateUtility::getFormattedEndDate($request->get('end_date'));

        $storeWiseOrders = Order::getStoreOrdersByInterval([], $startDate, $endDate)->groupBy('store_id');
        return $storeWiseOrders->map(function ($orders, $storeId) {
            $store = Store::getStoreById($storeId);
            return [
                "store_id" => $store->id,
                "name" => $store->name,
                "total_orders" => $orders->count(),
                "total_sales" => $orders->sum('total'),
                "total_customers" => $orders->unique('customer_id')->where('customer_id', '!=', null)->count()
            ];
        })->sortByDesc('total_sales')->skip(0)->take(config('settings.top_stores'));
    }

    public function getStoreSaleReport($request, $refresh = false)
    {
        $startDate = StartEndDateUtility::getFormattedStartDate($request->get('start_date'));
        $endDate = StartEndDateUtility::getFormattedEndDate($request->get('end_date'));

        $cacheKey = str_replace(' ', '-', "store-sale-".$startDate."-".$endDate);
        $cacheKey = str_replace(':', '-', $cacheKey);

        if(!$refresh) {
            $cachedResults = Cache::get($cacheKey);
            if(!empty($cachedResults)) return collect(json_decode($cachedResults, true));
        }

        $query = OrderItem::selectRaw('
            s.id as store_id,
            s.name as store_name,
            order_items.id,
            order_items.order_id as order_id,
            o.customer_id as customer_id,
            o.platform as platform,
            ROUND(order_items.mrp*quantity, 2) as total_mrp,
            ROUND(order_items.original_price*quantity, 2) as total_price,
            order_items.quantity as quantity,
            ROUND(order_items.subtotal, 2) as subtotal,
            ROUND(order_items.tax, 2) as tax,
            ROUND(order_items.original_price*quantity - order_items.total, 2) as discount,
            ROUND((order_items.mrp - order_items.original_price)*order_items.quantity, 2) as promotions,
            ROUND(order_items.total, 2) as total,
            ROUND(oic.commission, 2) as total_commission,
            IFNULL(op.loyalty_payment, 0) as loyalty_payment,
            IFNULL(op.online_payment, 0) as online_payment
        ')
            ->join("orders as o", "o.id", "=", "order_items.order_id")
            ->join("stores as s", "s.id", "=", "o.store_id")
            ->join(\DB::raw('(select order_id, sum(if(method="points", value, 0))as loyalty_payment, sum(if(method="online", value, 0))as online_payment from order_payments, orders where orders.id = order_payments.order_id and order_payments.status="completed" group by order_id) op'), 'op.order_id', '=', 'o.id')
            ->leftJoin("order_item_commission as oic", "order_items.id", "=", "oic.order_item_id");

        $query->whereRaw("o.status = 'fulfilled' and o.invoiced_at between '".$startDate."' and '".$endDate."'");
        $query->whereIn('order_items.status', ['fulfilled', 'returned']);

        $orderItems = $query->get();
        $storeWiseResult = $orderItems->groupBy('store_id');

        $orderPayments = OrderPayment::selectRaw('o.store_id, o.id, sum(if(method="points", value, 0))as loyalty_payment, sum(if(method="online", value, 0)) as online_payment')
                            ->join("orders as o", "o.id", "=", "order_payments.order_id")
                            ->whereRaw("o.status = 'fulfilled' and o.invoiced_at between '".$startDate."' and '".$endDate."' and order_payments.status='completed'")
                            ->groupBy('o.id')->get();

        $response = $storeWiseResult->map(function($orderItems, $storeId) use ($orderPayments) {
            $netSales = $orderItems->sum('total');
            $totalOrders = $orderItems->unique('order_id')->count();
            $mrpSales = $orderItems->sum('total_mrp');
            $spSales = $orderItems->sum('total_price');
            $totalCustomers = $orderItems->unique('customer_id')->where('customer_id', "!=", null)->count();
            $orderItemsWithCustomers = $orderItems->where("customer_id", "!=", null);
            $salesWithCustomerId = $orderItemsWithCustomers->sum('total');
            $avgOrderValue = !empty($totalOrders) ? $netSales/$totalOrders : 0;
            $avgBasketValue = !empty($totalCustomers) ? $salesWithCustomerId/$totalCustomers : 0;
            $discount = $orderItems->sum('discount');
            $appDiscount = $orderItems->where('platform', Order::PLATFORM_CUSTOMER)->sum('discount');
            $posDiscount = $orderItems->where('platform', Order::PLATFORM_POS)->sum('discount');
            $commission = $orderItems->sum('total_commission');
            $promotion = $orderItems->sum('promotions');
            $appOrders = $orderItems->where('platform', Order::PLATFORM_CUSTOMER)->groupBy('order_id')->count();
            $appSales = $orderItems->where('platform', Order::PLATFORM_CUSTOMER)->sum('total_mrp');
            $discountPerc = !empty($spSales) ? ($discount/$spSales)*100 : 0;
            $promoPerc =  !empty($mrpSales) ? ($promotion/$mrpSales)*100 : 0;
            $commissionPerc = !empty($netSales) ? ($commission/$netSales)*100 : 0;
            $onlinePayment = $orderPayments->where('store_id',$storeId)->sum('online_payment');
            $loyaltyPayment = $orderPayments->where('store_id',$storeId)->sum('loyalty_payment');

            return [
                "store_id" => $storeId,
                "store_name" => $orderItems->first()->store_name,
                "net_sales" => $netSales,
                "total_orders" => $totalOrders,
                "customers" => $totalCustomers,
                "mrp_sales" => $mrpSales,
                "sp_sales" => $spSales,
                "app_orders" => $appOrders,
                "app_sales" => $appSales,
                "promotions" => $promotion,
                "discount" => $discount,
                "app_discount" => $appDiscount,
                "pos_discount" => $posDiscount,
                "commission" => $commission,
                "avg_order_size" => $avgOrderValue,
                "avg_basket_size" => $avgBasketValue,
                "discountPerc" => $discountPerc,
                "promoPerc" => $promoPerc,
                "commissionPerc" => $commissionPerc,
                "onlinePayment" => $onlinePayment,
                "loyaltyPayment" => $loyaltyPayment
            ];
        });

        Cache::put($cacheKey, json_encode($response), $seconds = 60*30);

        return $response;
    }

    private function getStoreSaleFromCache($key) {

    }
}
