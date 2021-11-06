<?php


namespace App\Services;

use App\Models\StoreDevice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\StoreDevicePayment;
use Illuminate\Support\Facades\Log;


class PaymentCallbackService extends Service
{
    private function processData(Request $request, StoreDevicePayment $storeDevicePayment)
    {
        $storeDevicePayment->serial_no = $request->deviceSerial;
        $storeDevicePayment->amount = $request->amount;
        $storeDevicePayment->payment_mode = $request->paymentMode;
        $storeDevicePayment->txn_id = $request->txnId;
        $storeDevicePayment->status = $request->status;
        $storeDevicePayment->posting_date = Carbon::createFromTimestampMs($request->postingDate)->toDateTime();
        $storeDevicePayment->ezetap_response = $request->all();
        $storeDevicePayment->client_ip = $request->ip();

        return $storeDevicePayment;
    }

    public function create(Request $request)
    {
        $storeDevicePayment = new StoreDevicePayment();
        $storeDevicePayment = $this->processData($request, $storeDevicePayment);
        $storeDevicePayment->save();
    }
}
