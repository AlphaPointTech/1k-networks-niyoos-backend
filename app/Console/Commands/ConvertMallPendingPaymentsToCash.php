<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class ConvertMallPendingPaymentsToCash extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'convert:mall-pending-payment-orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Jugaad command to convert 1k mall pending payment orders to pending';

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

        $orders = Order::where('ref_id', 'LIKE', 'O1KM%')->where('status', Order::STATUS_PENDING_PAYMENT)->get();
        $orderIds = $orders->pluck('id')->toArray();
        Order::whereIn('id', $orderIds)->update(['status' => Order::STATUS_HOLD]);
    }
}
