<?php

namespace App\Helpers\PaymentGateways\Razorpay;

use Carbon\Carbon;
use App\Helpers\PaymentGateways\PaymentGatewayResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Razorpay\Api\Errors\SignatureVerificationError;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\PaymentLog;
use App\Models\RazorpayLog;

class Razorpay
{

    private $fields = [];
    private $notes = [];
    private $addons = [];
    private $error = [];

    private $options = [];
    private $prefill = [];

    private function setFields($key, $value)
    {
        $this->fields[$key] = $value;
        return $this;
    }

    private function setNotes($key, $value)
    {
        $this->notes[$key] = $value;
        return $this;
    }

    private function setPrefill($key, $value)
    {
        $this->prefill[$key] = $value;
        return $this;
    }

    private function setOptions($key, $value)
    {
        $this->options[$key] = $value;
        return $this;
    }

    private function setAddons($key, $value)
    {
        $this->addons[$key] = $value;
        return $this;
    }

    private function setRazorPayFields($order)
    {
        $this->setOptions('id', $order['id'])->setOptions('entity', $order['entity'])->setOptions('receipt', $order['receipt'])
            ->setOptions('notes', $order['notes'])->setOptions('currency', $this->fields['currency'])->setOptions('amount', $this->fields['amount'])
            ->setOptions('payment_capture', true)->setOptions('amount_paid', $order['amount_paid'])->setOptions('amount_due', $order['amount_due'])
            ->setOptions('status', $order['status'])->setOptions('attempts', $order['attempts'])->setOptions('created_at', $order['created_at']);
    }

    private function setUserFields($request, $type)
    {
        $order = Order::find($request->order_id);
        $orderId = $order->id;
        //TODO: FIX THIS PROPERLY WITH DISCUSSION
        $amount = ($order->total * 100) - ($order->payments->sum('value') * 100);
        $amount =$order->payments->where('method', OrderPayment::METHOD_ONLINE)->first()->value * 100;
        $this->setFields('amount', $amount)->setFields('currency', 'INR')->setFields('receipt', $orderId)->setFields('payment_capture', true);
        $this->setNotes('productinfo', ucfirst($type))->setNotes('txnid', $orderId);
    }

    function createOrderForApi($request, $type = false)
    {
        $this->createOrderForRazorpay($request, $type);
        if(empty($this->getError())){
            return ['payment_params' => $this->options];
        }
        else
            return response(['errors' => [$this->getError()], 'message' => $this->getError()], 422);
    }

    function createOrderForRazorpay($request, $type = false)
    {
        $this->setUserFields($request, $type);
        $this->createLog('razorpay', $this->fields['receipt'], $this->fields, 'create_order', $request);
        $order = RazorpayHelper::getInstance()->createOrder($this->fields);
        if(!empty($order)) {
            $this->setFields('order_id', $order['id']);
            $this->createLog('razorpay', $this->fields['receipt'], $order['id'], 'order_created', false, $order);
            // $this->setRazorPayFields($request, $order);
            $this->setOptions('id', $order['id'])->setOptions('entity', $order['entity'])->setOptions('receipt', $order['receipt'])
                ->setOptions('notes', $order['notes'])->setOptions('currency', $this->fields['currency'])->setOptions('amount', $this->fields['amount'])
                ->setOptions('payment_capture', true)->setOptions('amount_paid', $order['amount_paid'])->setOptions('amount_due', $order['amount_due'])
                ->setOptions('status', $order['status'])->setOptions('attempts', $order['attempts'])->setOptions('created_at', $order['created_at']);
        } else
            $this->setError(['error' => 'Order not created at payment gateway.']);
    }

    public function createLog($gateway, $orderId, $fields, $type, $request = false, $response = false)
    {
        if ($type == 'create_order') {
            $paymentLog = new PaymentLog();
            $paymentLog->order_id = $orderId;
            $paymentLog->request = json_encode($fields);
            $paymentLog->gateway = $gateway;
            $paymentLog->save();
        } else if($type == 'order_created') {
            $paymentLog = PaymentLog::where('order_id', $orderId)->first();
            $paymentLog->gateway_order_id = $fields;
            $paymentLog->save();
        }
    }

    public function updateLog($orderId, $response)
    {
        $paymentLog = PaymentLog::where('gateway_order_id', $orderId)->first();
        $paymentLog->response = json_encode($response);
        $paymentLog->save();
        return $paymentLog->order_id;
    }

    public function getError()
    {
        return $this->error;
    }

    public function setError($error)
    {
        $this->error = $error;
    }

    public function checkPaymentStatus( $transaction_id )
    {
        try {
            $response = RazorpayHelper::getInstance()->checkOrderStatus( $transaction_id );
        } catch (RequestException $requestException) {
            $response = $requestException->getResponse();
        }

        return $response;
    }

    function processPayment(Request $request)
    {
        $razorpaySignature = $request->headers->get('x-razorpay-signature');
        // \Log::info($razorpaySignature);
        if ($razorpaySignature)
        {
            try {
                RazorpayHelper::getInstance()->verifyWebhookSignature(json_encode($request->all()), $razorpaySignature);
                $event = $request['event'];
                $response = new PaymentGatewayResponse();

                if($event == 'payment.captured' || $event == 'payment.failed'){
                    $gatewayOrderId = $request->input('payload.payment.entity.order_id');
                    $amount = $request->input('payload.payment.entity.amount');
                    $isSuccess = ($request->input('payload.payment.entity.status') === 'captured') ? true : false;
                    $reason = $request->input('payload.payment.entity.error_description');
                    $ntOrderID = $this->updateLog($gatewayOrderId, $request->input('payload.payment.entity'));

                    return $response->setOrderId($ntOrderID)->setAmount($amount)->setSuccess($isSuccess)->setReason($reason);
                }
            } catch (SignatureVerificationError $error) {
                \Log::error('Signature mismatch');
                $response = new PaymentGatewayResponse();
                return $response->setOrderId('')->setSuccess(false)->setReason('Signature mismatch!');
            } catch (Exception $exception){
                \Log::error($exception->getMessage());
                return null;
            }
        }
        return null;
    }

    public function getSmartCollectParameters($storeID, $types)
    {
        $fields['receivers']['types'] = $types;
        $fields['description'] = '';
        $fields['notes'] = ['store_id' => $storeID];
        $razorpayLog = new RazorpayLog();
        $razorpayLog->store_id = $storeID;
        $razorpayLog->request_type= 'qr_code';
        $razorpayLog->request = json_encode($fields);
        $razorpayLog->save();
        $response = RazorpayHelper::getInstance()->createVirtualAccount($fields);
        $razorpayLog->response = json_encode($response);
        $razorpayLog->save();
        return ['qr_code' => $response['receivers'][0]['short_url'], 'vpa' => $response['id']];
    }

    public function getVirtualPayments($vpa)
    {
        $response = RazorpayHelper::getInstance()->getVirtualAccountPayments($vpa);
        return $response;
    }
}
