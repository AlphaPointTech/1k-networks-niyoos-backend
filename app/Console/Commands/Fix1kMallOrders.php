<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\FluidOrder\OrderItemService;

class Fix1kMallOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:1k-orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to fix 1k mall orders';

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
        $service = new OrderItemService;
        $orderItems = OrderItem::with('order')->whereHas('order', function($query){
            $query->where('status', Order::STATUS_FULFILLED)
                ->where('ref_id','like','%O1KM%');
        })->get();

        foreach($orderItems as $orderItem) {
            if($orderItem->status != OrderItem::STATUS_FULFILLED) {
                $orderItem->status = OrderItem::STATUS_FULFILLED;
                $orderItem->save();
                $service->modifyInventory($orderItem, $orderItem->order->store_id);
            }
        }

    }
}
