<?php

namespace App\Console;

use App\Console\Commands\AndroidSubscribeToTopic;
use App\Console\Commands\CalculateItemCommission;
use App\Console\Commands\ClearCache;
use App\Console\Commands\GenerateNTOrder;
use App\Console\Commands\LuckyDrawWinners;
use App\Console\Commands\SendAndroidPushNotification;
use App\Console\Commands\SyncNTProducts;
use App\Console\Commands\UpdateStorePrices;
use App\Console\Commands\SubscribeAllCustomersToStoreTopic;
use App\Console\Commands\UpdateWholesalePrices;
use App\Jobs\SendSpecialReportOrderItems;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    const TIMEZONE = 'Asia/Kolkata';

    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        SyncNTProducts::class,
        CalculateItemCommission::class,
        GenerateNTOrder::class,
        ClearCache::class,
        UpdateStorePrices::class,
        UpdateWholesalePrices::class,
        SendAndroidPushNotification::class,
        AndroidSubscribeToTopic::class,
        LuckyDrawWinners::class,
        SubscribeAllCustomersToStoreTopic::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('sync:nt_products')
            ->everyTenMinutes();
        $schedule->command('calculate:commission')
            ->everyFifteenMinutes();
        $schedule->command('generate:nt_order')
            ->dailyAt('01:00')
            ->timezone(self::TIMEZONE);
        $schedule->command('1kmall:create_store_order')
            ->dailyAt('07:00')
            ->timezone(self::TIMEZONE);
        $schedule->command('update:store-prices')
            ->dailyAt('04:00')
            ->timezone(self::TIMEZONE);
        $schedule->command('update:wholesaling')
            ->dailyAt('04:15')
            ->timezone(self::TIMEZONE);
        $schedule->command('gasoil:update')
            ->dailyAt('04:45')
            ->timezone(self::TIMEZONE);
        $schedule->command("orders:cancel-pending")
            ->dailyAt('05:00')
            ->timezone(self::TIMEZONE);
        $schedule->job(new SendSpecialReportOrderItems)
            ->dailyAt('06:00')
            ->timezone(self::TIMEZONE);
        $schedule->command("resolve:sync-error")
            ->everyTwoHours();
        $schedule->command("notification:android")
            ->everyFiveMinutes();
        $schedule->command("lucky_draw:winners")
            ->everyFiveMinutes();

        //Scheduler Logs
        $schedule->command('schedule-monitor:sync')->dailyAt('04:56');
        $schedule->command('schedule-monitor:clean')->daily();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
