<?php


namespace App\Services\Stats;


use App\Helpers\Utils\StartEndDateUtility;
use App\Helpers\Utils\MoneyFormatterUtility;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Store;
use Illuminate\Http\Request;

class DashboardStatsService
{
    protected $storeStatsService;

    public function __construct()
    {
        $this->storeStatsService = new StoreStatsService();
    }

    public function getOrderRelatedStats(Request $request)
    {
        $startDate = StartEndDateUtility::getFormattedStartDate($request->get('start_date'));
        $endDate = StartEndDateUtility::getFormattedEndDate($request->get('end_date'));
        $stores = $request->get('stores', []);

        // Get sales
        $saleOrders = Order::getStoreOrdersByInterval($stores, $startDate, $endDate);
        $totalSale = $saleOrders->sum('total');

        // Get orders
        $totalOrders = $saleOrders->count();

        // Get orders with customer id count
        $ordersWithCustomerCount = $saleOrders->unique('customer_id')->where('customer_id', '!=', null)->count();

        // Get orders total sale with customer id
        $totalOrdersWithCustomerSale = $saleOrders->where('customer_id', '!=', null)->sum('total');

        // get average basket size
        $avgBasketSize = !empty($ordersWithCustomerCount) ? round($totalOrdersWithCustomerSale/$ordersWithCustomerCount, 2) : 0;

        // get average order size
        $avgOrderSize = !empty($totalOrders) ? round(($totalSale/$totalOrders), 2) : 0;

        // get Customers
        $customerCount = Order::getDistinctCustomersForOrdersByInterval($startDate, $endDate, $stores);

        return array(
            'orders' => [
                "title" => "Orders",
                "value" => $totalOrders,
            ],
            'customers' => [
                "title" => "Customers",
                "value" => $customerCount
            ],
            'avg_order_size' => [
                "title" => "Avg. order size"." (".number_format($totalSale, 2)." / ".$totalOrders.")",
                "value" => "&#8377; ".number_format($avgOrderSize)
            ],
            'avg_basket_size' => [
                "title" => "Avg. basket size"." (".number_format($totalOrdersWithCustomerSale, 2)." / ".$customerCount.")",
                "value" => "&#8377; ".number_format($avgBasketSize)
            ]
        );
    }

    public function getOrderItemRelatedStats(Request $request)
    {
        $startDate = StartEndDateUtility::getFormattedStartDate($request->get('start_date'));
        $endDate = StartEndDateUtility::getFormattedEndDate($request->get('end_date'));
        $stores = $request->get('stores', []);

        $query = OrderItem::selectRaw('
            order_items.id,
            order_items.order_id as order_id,
            o.platform as platform,
            ROUND(order_items.mrp * quantity, 2) as total_mrp,
            ROUND(order_items.price * quantity, 2) as total_price,
            order_items.quantity as quantity,
            ROUND(order_items.subtotal, 2) as subtotal,
            ROUND(order_items.tax, 2) as tax,
            ROUND(order_items.original_price*quantity - order_items.total, 2) as discount,
            ROUND((order_items.mrp - order_items.original_price)*order_items.quantity, 2) as promotions,
            ROUND(order_items.total, 2) as total,
            ROUND(oic.commission, 2) as total_commission
        ')
            ->join("orders as o", "o.id", "=", "order_items.order_id")
            ->leftJoin("order_item_commission as oic", "order_items.id", "=", "oic.order_item_id");

        $query->whereRaw("o.status = 'fulfilled' and o.ordered_at between '".$startDate."' and '".$endDate."'");
        $query->whereIn('order_items.status', ['fulfilled', 'returned']);

        if($stores)
        {
            $query->whereIn('o.store_id', $stores);
        }
        else{
            $testStores = config('app.TEST_STORES');
            if (!empty($testStores)) {
                $testStores = explode(",", trim(config('app.TEST_STORES')));
                $query->whereNotIn('o.store_id', $testStores);
            }
        }


        $orderItems = $query->get();

        $totalSales = $orderItems->sum('total');
        $totalMrp = $orderItems->sum('total_mrp');
        $totalSellingPrice = $orderItems->sum('total_price');
        $totalAppSellingPrice = $orderItems->where('platform', Order::PLATFORM_CUSTOMER)->sum('total_price');
        $promotion = $orderItems->sum('promotions');
        $discount = $orderItems->sum('discount');
        $appDiscount = $orderItems->where('platform', Order::PLATFORM_CUSTOMER)->sum('discount');
        $posDiscount = $orderItems->where('platform', Order::PLATFORM_POS)->sum('discount');
        $commission = $orderItems->sum('total_commission');

        $promotionPerc = !empty($totalMrp) ? round(($promotion/$totalMrp)*100, 2) : 0;
        $discountPerc = !empty($totalSellingPrice) ? round(($discount/$totalSellingPrice)*100, 2) : 0;
        $appDiscountPerc = !empty($totalAppSellingPrice) ? round(($appDiscount/$totalAppSellingPrice)*100, 2) : 0;
        $posDiscountPerc = !empty($totalSellingPrice) ? round(($posDiscount/$totalSellingPrice)*100, 2) : 0;
        $commissionPerc = !empty($totalSales) ? round(($commission/$totalSales)*100, 2) : 0;

        return array(
            "total_mrp" => [
                "title" => "MRP Sales",
                "value" => "&#8377; ".MoneyFormatterUtility::India($totalMrp)
            ],
            "total_selling_price" => [
                "title" => "SP Sales",
                "value" => "&#8377; ".MoneyFormatterUtility::India($totalSellingPrice)
            ],
            'sales' => [
                "title" => "Net Sales",
                "value" => "&#8377; ".MoneyFormatterUtility::India($totalSales)
            ],
            "promotions" => [
                "title" => "Promotions",
                "value" => "&#8377; ".MoneyFormatterUtility::India($promotion)." (".number_format($promotionPerc, 2)."%)"
            ],
            "discounts" => [
                "title" => "Discounts",
                "value" => "&#8377; ".MoneyFormatterUtility::India($discount)." (".number_format($discountPerc, 2)."%)"
            ],
            "commission" => [
                "title" => "Commission",
                "value" => "&#8377; ".MoneyFormatterUtility::India($commission)." (".number_format($commissionPerc, 2)."%)"
            ],
            "app_discounts" => [
                "title" => "App Discounts",
                "value" => "&#8377; ".MoneyFormatterUtility::India($appDiscount)." (".number_format($appDiscountPerc, 2)."%)"
            ],
            "pos_discounts" => [
                "title" => "PoS Discounts",
                "value" => "&#8377; ".MoneyFormatterUtility::India($posDiscount)." (".number_format($posDiscountPerc, 2)."%)"
            ]
        );
    }

    public function getTopStoresStats(Request $request)
    {
        $storeWiseOrders = $this->storeStatsService->getTopStoresStats($request);
        $storesCollection = collect($storeWiseOrders);
        $storeIds = $storesCollection->pluck('store_id')->toArray();
        $otherStores = Store::NotIn($storeIds)->active()->withoutTestStores()->get();
        $otherStores = $otherStores->map(function($store) {
            return array(
                "store_id" => $store->id,
                "name" => $store->name,
                "total_orders" => 0,
                "total_sales" => 0,
                "total_customers" => 0
            );
        });

        $topStores = $storeWiseOrders->count() ? $storeWiseOrders->merge($otherStores) : $otherStores;

        return [
            'top_stores' => $topStores
        ];
    }

    public function getAppOrderStats(Request $request)
    {
        $startDate = StartEndDateUtility::getFormattedStartDate($request->get('start_date'));
        $endDate = StartEndDateUtility::getFormattedEndDate($request->get('end_date'));
        $stores = $request->get('stores', []);


        $query = OrderItem::selectRaw('
            order_items.id,
            order_items.order_id as order_id,
            o.platform as platform,
            ROUND(order_items.mrp * quantity, 2) as total_mrp,
            ROUND(order_items.price * quantity, 2) as total_price,
            order_items.quantity as quantity,
            ROUND(order_items.subtotal, 2) as subtotal,
            ROUND(order_items.tax, 2) as tax,
            ROUND(order_items.total, 2) as total
        ')
            ->join("orders as o", "o.id", "=", "order_items.order_id");

        $query->whereRaw("o.ordered_at between '".$startDate."' and '".$endDate."'")
                ->where('o.platform', Order::PLATFORM_CUSTOMER);

        if($stores)
        {
            $query->whereIn('o.store_id', $stores);
        }
        else{
            $testStores = config('app.TEST_STORES');
            if (!empty($testStores)) {
                $testStores = explode(",", trim(config('app.TEST_STORES')));
                $query->whereNotIn('o.store_id', $testStores);
            }
        }

        $orderItems = $query->get();

        $mrpSales = $orderItems->sum('total_mrp');
        $spSales = $orderItems->sum('total_price');
        $orderCount = $orderItems->unique('order_id')->count();


        return array(
            'app_mrp_sales' => [
                "title" => "App MRP Sales",
                "value" => "&#8377; ".number_format($mrpSales),
            ],
            'app_sp_sales' => [
                "title" => "App SP Sales",
                "value" =>  "&#8377; ".number_format($spSales),
            ],
            'app_orders_count' => [
                "title" => "Total App Orders",
                "value" => "&#8377; ".number_format($orderCount),
            ],
        );
    }
}
