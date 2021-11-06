<?php

namespace App\Listeners;
use App\Services\LoyaltyPointService;
use App\Events\OrderCancelled;
use App\Models\LoyaltyPoint;

class AfterOrderCancelled
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  OrderCancelled  $event
     * @return void
     */
    public function handle(OrderCancelled $event)
    {
        $order =  $event->getOrder();
    }
}
