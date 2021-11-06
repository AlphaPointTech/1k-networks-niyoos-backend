<?php

namespace App\Console\Commands;

use App\Models\CustomerDevice;
use App\Services\Notification\AndroidPushNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class AndroidSubscribeToTopic extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fcm:subscribe';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Subscribe all users to general topic';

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
            $fcmTokens = CustomerDevice::get()->pluck('fcm_token')->all();
            $service = new AndroidPushNotification();
            Log::info(count($fcmTokens));
            Log::info("Running ....");
            $chunks = array_chunk($fcmTokens, 1000);
            foreach ($chunks as $chunk) {
                $service->subscribeTopic('general', $chunk);
            }
            Log::info("Finished ....");
        } else {
            $this->info("Why the fuck you are running this command in staging! Thank god I put this restriction. Tata bye bye ...");
        }
    }
}
