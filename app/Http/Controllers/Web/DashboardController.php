<?php

namespace App\Http\Controllers\Web;

use App\Helpers\Utils\StartEndDateUtility;
use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Services\Stats\DashboardStatsService;
use App\Services\Stats\StoreStatsService;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\Order;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    protected $dashboardStatsService;
    protected $storeStatsService;

    public function __construct()
    {
        $this->dashboardStatsService = new DashboardStatsService();
        $this->storeStatsService = new StoreStatsService();
    }

    public function index(Request $request)
    {
        $formData = [
            "start_date" => StartEndDateUtility::getFormattedStartDate($request->get('start_date')),
            "end_date" => StartEndDateUtility::getFormattedEndDate($request->get('end_date')),
            "stores" => $request->get('stores', []),
        ];
        $stores = Store::getActiveStoreList();
        $hash = md5(serialize($formData));

//        $topStores = $this->dashboardStatsService->getTopStoresStats($request);

        $orderStats = Cache::remember('order_'.$hash, '900', function() use($request){
           return $this->dashboardStatsService->getOrderRelatedStats($request);
        });


        $orderItemStats = Cache::remember('items'.$hash, '900', function() use($request){
            return $this->dashboardStatsService->getOrderItemRelatedStats($request);
        });

        $colors = ["bg-blue", "bg-blue-grey", "bg-cyan", "bg-dark", "bg-green", "bg-gray", "bg-gray-dark"];

//        $feedbackCount = Feedback::where('type','feedback')
//            ->where('feedback->rating','>',0)
//            ->whereBetween('created_at', [$formData['start_date'], $formData['end_date']])
//            ->count();
//
//        $feedbackStats = array(
//            'feedback_count' => [
//            "title" => "Feedback Count",
//            "value" => $feedbackCount,
//        ]);

        $appOrders = Cache::remember('app'.$hash, '900', function() use($request){
            return $this->dashboardStatsService->getAppOrderStats($request);
        });


//        $storeSale = $this->storeStatsService->getStoreSaleReport($request, $request->has('start_date'));

        $response = [
            'formData' => $formData,
            'stats' => array_merge($orderItemStats, $orderStats),
            'stats_app' => $appOrders,
//            'top_stores' => $topStores,
            'allStores' => $stores->toArray(),
//            'feedback_count' => $feedbackCount,
            'colors' => $colors,
//            'store_info' => $storeSale->toArray(),
        ];

        return view('web.dashboard', $response);
    }
}
