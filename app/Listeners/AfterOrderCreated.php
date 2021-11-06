<?php

namespace App\Listeners;
use App\Events\OrderCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Order;
use App\Jobs\Sms\Order\SendOrderFullfilledSms;
use App\Models\AppNotification;
use App\Models\CustomerDevice;
use App\Services\Notification\AndroidPushNotification;

class AfterOrderCreated
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param OrderCreated $event
     * @return void
     */
    public function handle(OrderCreated $event)
    {
        $order = $event->getOrder();

        //App Notification
        if (!empty($order->customer_id)) {
            $fcmTokens = CustomerDevice::where('customer_id', $order->customer_id)->groupBy('fcm_token')->get()->pluck('fcm_token')->all();
            if (!empty($fcmTokens)) {
                $appNotification = new AppNotification();
                $appNotification->title = '1K Kirana Bazaar';
                $appNotification->description = 'Your order has been placed';
                $appNotification->android_type = AppNotification::TYPE_ORDER_STATUS;
                $appNotification->action_url = 'kirana://consumer/appLink/orderDetails/' . $order->ref_id;
                $service = new  AndroidPushNotification();
                $service->send($appNotification, $fcmTokens);
            }
        }

        //Sms Nottification
        switch($order->status) {
            case Order::STATUS_FULFILLED:
                SendOrderFullfilledSms::dispatch($order);
                break;
        }
    }
}
