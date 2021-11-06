<?php
namespace App\Services\Order;

use App\Models\OrderPayment;
use App\Models\Order;
use App\Exceptions\ServiceException;
use Illuminate\Support\Arr;
use App\Helpers\RewardPointsHelper;
use App\Models\LoyaltyPoint;

trait OrderPaymentService
{
    public function addPaymentToOrder(Order $order, array $payment)
    {
        if(!$this->checkPaymentExist($order->id, $payment)) {
            $orderPayment = new OrderPayment();
            if (!empty($payment['transaction_id'])) {
                $orderPayment->transaction_id = $payment['transaction_id'];
            }
            $orderPayment->method = $payment['method'];
            $orderPayment->value = $payment['value'];
            $orderPayment->order()->associate($order);
            $orderPayment->save();

            if ($payment["method"] === OrderPayment::METHOD_LOYALTY)
            {
                $transaction = null;
                if (!empty($payment['transaction_id'])) {
                  $transaction_id = $payment["transaction_id"];
                  $transaction = LoyaltyPoint::find($transaction_id);
                }

                if (empty($transaction)) {
                  $transaction = new LoyaltyPoint();
                  $transaction->points = $payment['points'];
                  $transaction->customer_id = $order->customer_id;
                  $transaction->type = LoyaltyPoint::TYPE_REDEEMED;;
                }
                $transaction->status = LoyaltyPoint::STATUS_ACTIVE;
                $transaction->order_id = $order->id;
                $transaction->description = 'Against Order ID : '.$order->ref_id;
                $transaction->valid_from = date('Y-m-d');
                $transaction->valid_to = date('Y-m-d', strtotime('+1 months'));
                $transaction->save();
            }
        }
    }

    private function checkPaymentExist(string $orderId, array $payment)
    {
        if (empty($payment['transaction_id'])) {
            return OrderPayment::where('order_id', $orderId)
                ->where('method', $payment['method'])
                ->where('value', $payment['value'])
                ->exists();
        }
        return OrderPayment::where('order_id', $orderId)
            ->where('transaction_id', $payment['transaction_id'])
            ->where('method', $payment['method'])
            ->where('value', $payment['value'])
            ->exists();
    }

}
