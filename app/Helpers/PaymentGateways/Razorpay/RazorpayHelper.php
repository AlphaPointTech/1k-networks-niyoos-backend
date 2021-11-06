<?php

namespace App\Helpers\PaymentGateways\Razorpay;

use Carbon\Carbon;
use Razorpay\Api\Api as RazorpayClient;
use GuzzleHttp\Exception\RequestException;

class RazorpayHelper
{
    private static $razorpayHelper = null;
    private $api;

    public static function getInstance()
    {
        if(self::$razorpayHelper == null) {
            self::$razorpayHelper = new RazorpayHelper();
        }
        return self::$razorpayHelper;
    }

    private function __construct()
    {
        if (env('APP_ENV') === 'local') {
          $this->api = new RazorpayClient('rzp_test_fs12eTvUoohry4', '8KAea0H6YiqXlXVYeyiQhXNJ');
        } else {
          $this->api = new RazorpayClient(config('payments.razorpay.key'), config('payments.razorpay.secret'));
        }
    }

    public function createOrder($fields)
    {
        $order  = $this->api->order->create($fields);
        return $order;
    }

    public function verifyWebhookSignature($webhookBody, $webhookSignature)
    {
        return $this->api->utility->verifyWebhookSignature($webhookBody, $webhookSignature, config('payments.razorpay.webhook_secret'));
    }

    public function verifyPaymentSignature($attributes)
    {
        return $this->api->utility->verifyPaymentSignature($attributes);
    }

    public function checkOrderStatus($orderId)
    {
        return $this->api->order->fetch($orderId);
    }

    public function checkPaymentStatus($paymentId)
    {
        return $this->api->payment->fetch($paymentId);
    }

    public function createVirtualAccount($fields)
    {
        // $bharatQR = $api->virtualAccount->create(array('receivers' => array('types' => array('qr_code')), 'description' => 'First QR code', 'notes' => array('receiver_key' => 'receiver_value')));
        $responseObj = $this->api->virtualAccount->create($fields);
        $response['id'] = $responseObj['id'];
        $response['name'] = $responseObj['name'];
        $response['entity'] = $responseObj['entity'];
        $response['status'] = $responseObj['status'];
        $response['description'] = $responseObj['description'];
        $response['amount_expected'] = $responseObj['amount_expected'];
        $response['close_by'] = $responseObj['close_by'];
        $response['closed_at'] = $responseObj['closed_at'];
        $response['amount_paid'] = $responseObj['amount_paid'];
        $response['customer_id'] = $responseObj['customer_id'];
        $response['created_at'] = $responseObj['created_at'];
        foreach ($responseObj['notes'] as $key => $value) {
          $response['notes'][$key] = $responseObj['notes'][$key];
        }
        foreach ($responseObj['receivers'] as $i => $arrayValues) {
          foreach ($arrayValues as $key => $value) {
            $response['receivers'][$i][$key] = $value;
          }
        }
        return $response;
    }

    public function getVirtualAccountPayments($vpa)
    {
        $virtualAccount = $this->api->virtualAccount->fetch($vpa);
        $payments = $virtualAccount->payments();
        return !empty($payments['items']) ? $payments['items'] : null;
    }
}
