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


class SendPickupSms implements ShouldQueue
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
        $order->loadMissing('items','store');
        $quantity = $order->items->where('status', OrderItem::STATUS_FULFILLED)->sum('quantity');
        $total = $order->total;
        $store = $order->store;

        $sms = new Sms();
        $sms->driver('gupshup_txn')->send($this->order->customer->mobile, 'sms.order.pickup', ['quantity' => $quantity, 'store' => $store]);
    }
}
