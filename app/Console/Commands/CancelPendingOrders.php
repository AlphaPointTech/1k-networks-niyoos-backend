<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\Order\OrderService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CancelPendingOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-pending {days=2}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to cancel pending orders of specified number of days';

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
        $orderService = new OrderService();

        $days = $this->argument('days');

        $pendingOrders = Order::where("status", Order::STATUS_PENDING_PAYMENT)
                                ->where("platform", Order::PLATFORM_CUSTOMER)
                                ->whereDate('created_at', '<=', Carbon::now()->subDays($days));

        $progressBar = $this->output->createProgressBar($pendingOrders->count());
        $progressBar->start();
        $pendingOrders->chunkById(3000, function ($orders) use ($progressBar, $orderService) {
            foreach ($orders as $order) {
                $orderService->cancel($order, true);
                $progressBar->advance();
            }
        });
        $progressBar->finish();
        return 0;
    }
}
