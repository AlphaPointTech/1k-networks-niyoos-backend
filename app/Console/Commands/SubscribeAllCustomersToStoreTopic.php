<?php

namespace App\Console\Commands;

use App\Models\Store;
use App\Services\Notification\AndroidPushNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;

class SubscribeAllCustomersToStoreTopic extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fcm:subscribe-stores';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (App::environment('production')) {
            $service = new AndroidPushNotification();
            $stores = Store::get();
            foreach ($stores as $store) {
                $topic = "store_" . $store->id;
                $customers = $store->customers()->get();
                foreach ($customers as $customer) {
                    $fcmTokens = $customer->devices()->get()->pluck('fcm_token')->all();
                    if (!empty($fcmTokens)) {
                        $chunks = array_chunk($fcmTokens, 1000);
                        foreach ($chunks as $chunk) {
                            $service->subscribeTopic($topic, $chunk);
                        }
                    }
                }
            }
        }else{
            $this->info("Why the fuck you are running this command in staging! Thank god I put this restriction. Tata bye bye ...");
        }
    }
}
