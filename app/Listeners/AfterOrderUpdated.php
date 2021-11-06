<?php

namespace App\Listeners;
use App\Events\OrderUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Order;
use App\Jobs\Sms\Order\SendOrderFullfilledSms;

class AfterOrderUpdated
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
     * @param  OrderUpdated  $event
     * @return void
     */
    public function handle(OrderUpdated $event)
    {
        $order =  $event->getOrder();

        switch($order->status) {
            case Order::STATUS_FULFILLED:
                SendOrderFullfilledSms::dispatch($order);
                break;
        }
    }
}
