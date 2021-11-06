<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\SqsService;
use Illuminate\Console\Command;

class SyncPosOrderToNiyotail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:order_to_niyotail {order_id}';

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
        $order = Order::findOrFail($this->argument('order_id'));
        $sqsService = new SqsService();
        $order->loadMissing('store','items.product.vendors',
            'items.inventoryTransaction.inventory', 'items.discounts', 'items.taxes');
        $sqsService->dispatchJobWithData($order->toArray(), 'pos_order', 'sync_order');
        $this->info('Process queued.');
        return true;
    }
}
