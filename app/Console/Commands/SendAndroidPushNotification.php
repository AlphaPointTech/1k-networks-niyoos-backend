<?php

namespace App\Console\Commands;

use App\Models\AppNotification;
use App\Services\Notification\AndroidPushNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendAndroidPushNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:android';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Android push notifications';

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
        $service = new  AndroidPushNotification();
        $appNotifications = AppNotification::active()
            ->where('sent', 0)
            ->where('published_date', '<', now())
            ->where('published_date', '>=', now()->subMinutes(10))
            ->get();
//        Log::info('SendAndroidPushNotification running...');
//        Log::info('Start'.now());
//        Log::info('End'.now()->subMinutes(10));
//        Log::info($appNotifications->count());
        foreach ($appNotifications as $appNotification) {
             $service->sendAll($appNotification);
            $appNotification->update(['sent' => 1]);
        }
    }
}
