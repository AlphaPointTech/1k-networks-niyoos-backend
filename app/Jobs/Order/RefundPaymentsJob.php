<?php

namespace App\Jobs\Order;

use App\Models\LoyaltyPoint;
use App\Models\Order;
use App\Services\CoinMaster\Dtos\PointDto;
use App\Services\CoinMaster\PointsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RefundPaymentsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $order;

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
        Log::info("Refund payments job called");
        $order = $this->order;
        if ($order->status == Order::STATUS_CANCELLED && !empty($order->customer_id)) {
            $order->loadMissing('points');
            $pointsPaid = abs($order->points->where('category', LoyaltyPoint::CATEGORY_PAYMENT)->sum('points'));
            $refundedTransactions = $order->points->where('category', LoyaltyPoint::CATEGORY_REFUND);
            if ($refundedTransactions->isEmpty() && ($pointsPaid > 0)) {
                $pointDto = new PointDto();
                $pointDto->customerId = $order->customer_id;
                $pointDto->category = LoyaltyPoint::CATEGORY_REFUND;
                $pointDto->source = $order;
                $pointDto->points = $pointsPaid;
                $pointService = new PointsService();
                $pointService->credit($pointDto);
            }
        }
    }
}
