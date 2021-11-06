<?php

namespace App\Jobs;

use App\Models\Customer;
use App\Models\Store;
use App\Services\Notification\AndroidPushNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SubscribeCustomerToStoreTopic implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $customer;
    private $store;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Customer $customer,Store $store)
    {
        $this->customer = $customer;
        $this->store = $store;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $topic = "store_" . $this->store->id;
        $fcmTokens = $this->customer->devices()->get()->pluck('fcm_token')->all();
        $service = new AndroidPushNotification();
        $chunks = array_chunk($fcmTokens, 1000);
        foreach ($chunks as $chunk) {
            $service->subscribeTopic($topic, $chunk);
        }
    }
}
