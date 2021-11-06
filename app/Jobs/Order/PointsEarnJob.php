<?php

namespace App\Jobs\Order;

use App\Models\LoyaltyPoint;
use App\Models\Order;
use App\Services\CoinMaster\Dtos\PointDto;
use App\Services\CoinMaster\PointsCalculator;
use App\Services\CoinMaster\PointsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PointsEarnJob implements ShouldQueue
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
            $toEarn = PointsCalculator::earning($order->total, $order->platform);
            $earnedTransaction = $order->points->where('category', LoyaltyPoint::CATEGORY_EARN);
            if ($earnedTransaction->isEmpty() && $toEarn > 0) {
                $pointDto = new PointDto();
                $pointDto->customerId = $order->customer_id;
                $pointDto->category = LoyaltyPoint::CATEGORY_EARN;
                $pointDto->source = $order;
                $pointDto->points = $toEarn;
                $pointService = new PointsService();
                $pointService->credit($pointDto);
            }
        }
    }
}
