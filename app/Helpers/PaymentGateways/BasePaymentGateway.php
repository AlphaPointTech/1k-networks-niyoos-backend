<?php

namespace App\Helpers\PaymentGateways;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;

abstract class BasePaymentGateway
{
    use DispatchesJobs;

    abstract function pay($request, $type = false);

    abstract function processPayment(Request $request);

    abstract function generateChecksum($request, $type = false);

    abstract function getTransactionStatus($orderId);

    public function createLog($orderId, $fields, $type, $transaction_type = false, $gateway = false)
    {

    }
}
