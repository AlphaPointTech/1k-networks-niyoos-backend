<?php

namespace App\Jobs\Order;

use App\Models\LoyaltyPoint;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CoinMaster\Dtos\PointDto;
use App\Services\CoinMaster\PointsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ReversePointsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Order $order;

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
        if ($order->status == Order::STATUS_FULFILLED && !empty($order->customer_id)) {
            $order->loadMissing('points');
            $reverseTransaction = $order->points->where('category', LoyaltyPoint::CATEGORY_REVERSAL);
            if ($reverseTransaction->isEmpty()) {
                $reversePoints = $this->getReversalPoints($order);
                if ($reversePoints > 0) {
                    $pointDto = new PointDto();
                    $pointDto->customerId = $order->customer_id;
                    $pointDto->category = LoyaltyPoint::CATEGORY_REVERSAL;
                    $pointDto->source = $order;
                    $pointDto->points = $reversePoints;
                    $pointService = new PointsService();
                    $pointService->debit($pointDto, false);
                }
            }
        }
    }

    private function getReversalPoints(Order $order)
    {
        $reversalPoints = 0;
        $returnedItems = $order->items->where('status', OrderItem::STATUS_RETURNED);
        $returnedItems->loadMissing('parentItem.order.points');
        foreach ($returnedItems as $item) {
            $earnedPoints = $item->parentItem->order->points->where('category', LoyaltyPoint::CATEGORY_EARN)->sum('points');
            if ($earnedPoints > 0) {
                $itemReveralPoints = ($earnedPoints / $item->parentItem->order->total) * $item->total;
                $reversalPoints = $reversalPoints + min(ceil($itemReveralPoints), $earnedPoints);
            }
        }
        return $reversalPoints;
    }
}
