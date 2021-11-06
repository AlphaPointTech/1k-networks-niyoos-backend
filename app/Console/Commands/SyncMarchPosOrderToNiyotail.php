<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\SqsService;
use Illuminate\Console\Command;

class SyncMarchPosOrderToNiyotail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:march_order_to_niyotail {start_date} {end_date}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will be used to manually sync any order to niyotail';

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
        $sqsService = new SqsService();
        $startDate = $this->argument('start_date');
        $endDate = $this->argument('end_date');

        Order::with('store','items.product.vendors', 'items.inventoryTransaction.inventory', 'items.discounts')
            ->whereRaw("date(convert_tz(invoiced_at, '+00:00', '+05:30')) >= '".$startDate."' and date(convert_tz(invoiced_at, '+00:00', '+05:30')) < '".$endDate."'")
            ->where('status', Order::STATUS_FULFILLED)
            ->doesntHave('syncedOrder')
            ->chunk(200, function($orders) use ($sqsService) {
                foreach ($orders as $order) {
                    $sqsService->dispatchJobWithData($order->toArray(), 'pos_order', 'sync_order');
                }
            });

        $this->info('Process queued.');
        return true;
    }
}
