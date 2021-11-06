<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Store;
use App\Grids\VirtualPaymentStoreGrid;
use App\Services\StoreService;

class VirtualPaymentController extends Controller
{
    public function index(Request $request)
    {
        $grid = VirtualPaymentStoreGrid::get();
        if ($request->ajax()) {
            return $grid;
        }

        return view('web.virtual_payments.index', [
            'grid' => $grid
        ]);
	   }

     public function storePayments($id, Request $request, StoreService $service)
     {
        $store = Store::with('storeParam')->find($id);
        $response = $service->getVirtualPaymentsForStore($store);
        $payments = $response['payments'];
        $vpa = $response['vpa'];
        return view('web.virtual_payments.payments', compact('payments', 'vpa', 'store'));
     }
}
