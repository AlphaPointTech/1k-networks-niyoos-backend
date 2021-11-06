<?php

namespace App\Jobs;

use App\Events\ReferralCreated;
use App\Models\LoyaltyPoint;
use App\Models\Referral;
use App\Services\CoinMaster\Dtos\PointDto;
use App\Services\CoinMaster\PointsCalculator;
use App\Services\CoinMaster\PointsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ReferralPointsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $referral;

    public function __construct(Referral $referral)
    {
        $this->referral = $referral;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $referral = $this->referral;
        //TODO:: check if referee has already been refeerred
        $pointDto = new PointDto();
        $pointDto->customerId = $referral->referral_id;
        $pointDto->category = LoyaltyPoint::CATEGORY_EARN;
        $pointDto->source = $referral;
        $pointDto->points = 200;
        $pointService = new PointsService();
        $pointService->credit($pointDto);

        $pointDto = new PointDto();
        $pointDto->customerId = $referral->reference_id;
        $pointDto->category = LoyaltyPoint::CATEGORY_EARN;
        $pointDto->source = $referral;
        $pointDto->points = 200;
        $pointService = new PointsService();
        $pointService->credit($pointDto);
    }
}
