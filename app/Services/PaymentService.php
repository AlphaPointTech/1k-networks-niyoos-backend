<?php

namespace App\Services;

use App\Models\Order;
use App\Services\Service;
use App\Helpers\PaymentGateways\Payment;
use App\Services\FluidOrder\OrderService;

class PaymentService extends Service
{
    private function initRazorpayTransaction($driver, $request, $payment, $paymentType = false)
    {
        return $payment->driver($driver)->createOrderForApi($request, $paymentType);
    }

    public function init($request)
    {
        $payment = new Payment();
        switch ($request->gateway) {
            case 'razorpay':
                $paymentOptions = $this->initRazorpayTransaction('razorpay', $request, $payment, $request->type);
                return $paymentOptions;
            default:
                break;
        }
    }

    public function razorpayCallback($request)
    {
        $payment = new Payment();
        try {
            $gatewayResponse = $payment->driver('razorpay')->processPayment($request);

            if (empty($gatewayResponse)) {
                \Log::info('No Gateway response');
                return;
            }
            if (!$gatewayResponse->isSuccess()) {
                //Payment Failed handling
            } else {
                $amount = $gatewayResponse->getAmount() / 100;
                $orderId = $gatewayResponse->getOrderId();
                $orderService = new OrderService();
                $orderService->receivedPayment($orderId, $amount);
            }
        } catch (\Exception $exception) {
            \Log::info($exception->getMessage());
            return;
        }
    }

    public function verifyPayment($request)
    {
        $order = Order::find($request->cart_id);
        if (empty($order) || $order->status == Order::STATUS_PENDING_PAYMENT) {
            return response()->json(["success" => false]);
        }
        return response()->json(["success" => true]);
    }
}
