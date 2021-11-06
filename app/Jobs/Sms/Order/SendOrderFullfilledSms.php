<?php

namespace App\Jobs\Sms\Order;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\App;
use App\Helpers\Sms\Sms;

class SendOrderFullfilledSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $order;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $order = $this->order;
        if(!empty($order->customer_id)) {
            $order->loadMissing('items','customer');
            $quantity = $order->items->where('status', OrderItem::STATUS_FULFILLED)->sum('quantity');
            $total = $order->total;

            $sms = new Sms();
            $sms->driver('gupshup_txn')->send($this->order->customer->mobile, 'sms.order.fullfilled', ['orderId' => $order->ref_id, 'quantity' => $quantity, 'total' => $total]);
        }
    }
}
