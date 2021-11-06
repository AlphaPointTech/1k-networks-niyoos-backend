<?php


namespace App\Http\Controllers\Web\Reports;


use App\Helpers\Utils\StartEndDateUtility;
use App\Http\Controllers\Controller;
use App\Services\DataTables\Tables\StoreSaleTableServiceReports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class DailyStoreSaleReportController extends Controller
{
    protected $storeSaleTableService = null;

    public function __construct()
    {
        $this->storeSaleTableService = new StoreSaleTableServiceReports();
    }

    public function index(Request $request)
    {
        $formData = [
            "start_date" => StartEndDateUtility::getFormattedStartDate($request->get('start_date'), 'Y-m-d'),
            "end_date" => StartEndDateUtility::getFormattedEndDate($request->get('end_date'), 'Y-m-d')
        ];
        $response = [
            'formData' => $formData,
            'jsonRoute' => route('web::store.sales-report.json', ["start_date" => $formData['start_date'],"end_date" => $formData['end_date']])
        ];

        return view('web.reports.daily-store-sale', $response);
    }

    public function json(Request $request)
    {
        $startDate = StartEndDateUtility::getFormattedStartDate($request->get('start_date'));
        $endDate = StartEndDateUtility::getFormattedEndDate($request->get('end_date'));

        $skip = $request->get('start', 0);
        $take = $request->get('length', 10);

        $filters = $request->get('columns', []);
        $order = $request->get('order', []);
        $globalFilter = $request->get('search')['value'];

        $count = $this->storeSaleTableService->count($startDate, $endDate, $filters, $globalFilter);
        $data = $this->storeSaleTableService->json($startDate, $endDate, $skip, $take, $filters, $order, $globalFilter);

        $response = array(
            "draw" => $request->get("draw", 1),
            "recordsTotal" => $count['total_rows'],
            "recordsFiltered" => $count['filtered_rows'],
            "data" => $data
        );

        return Response::json($response);
    }

    public function export(Request $request)
    {
        $startDate = StartEndDateUtility::getFormattedStartDate($request->get('start_date'));
        $endDate = StartEndDateUtility::getFormattedEndDate($request->get('end_date'));

        $skip = 0;
        $take = 0;

        $filters = $request->get('columns', []);
        $order = $request->get('order', []);
        $globalFilter = $request->get('search')['value'];

        $data = $this->storeSaleTableService->json($startDate, $endDate, $skip, $take, $filters, $order, $globalFilter);

        return $data->downloadExcel('daily_store_sale.csv',
            $writerType = null,
            $headings = true);
    }
}
