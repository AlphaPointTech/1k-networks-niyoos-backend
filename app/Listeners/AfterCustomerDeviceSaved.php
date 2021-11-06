<?php

namespace App\Listeners;

use App\Events\CustomerDeviceSaved;
use App\Services\Notification\AndroidPushNotification;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class AfterCustomerDeviceSaved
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
     * @param CustomerDeviceSaved $event
     * @return void
     */
    public function handle(CustomerDeviceSaved $event)
    {
        $service = new AndroidPushNotification();
        $fcmToken = $event->getFcmToken();
        if (App::environment('production')) {
            $service->subscribeTopic('general', array($fcmToken));
        } else {
            Log::info('test');
            $service->subscribeTopic('test', array($fcmToken));
        }
    }
}
