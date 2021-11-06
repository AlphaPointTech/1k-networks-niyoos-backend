<?php


namespace App\Http\Controllers\Web\Reports;


use App\Helpers\Utils\StartEndDateUtility;
use App\Http\Controllers\Controller;
use App\Services\Stats\StoreStatsService;
use Illuminate\Http\Request;

class StoreSaleReportController extends Controller
{
    protected $storeStatsService;

    public function __construct()
    {
        $this->storeStatsService = new StoreStatsService();
    }

    public function index(Request $request)
    {
        $formData = [
            "start_date" => StartEndDateUtility::getFormattedStartDate($request->get('start_date')),
            "end_date" => StartEndDateUtility::getFormattedEndDate($request->get('end_date')),
        ];

        $stores = $this->storeStatsService->getStoreSaleReport($request, true);

        $response = [
            'formData' => $formData,
            'store_info' => $stores->toArray(),
        ];

        return view('web.reports.store-sale', $response);
    }
}
