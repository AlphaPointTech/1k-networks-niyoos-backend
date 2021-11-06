<?php

namespace App\Services\CoinMaster;

use App\Exceptions\ServiceException;
use App\Models\LoyaltyPoint;
use App\Models\Order;
use App\Services\CoinMaster\Dtos\PointDto;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

class PointsService extends Service
{
    public function credit(PointDto $pointDto)
    {
        $loyaltyPoint = new LoyaltyPoint();
        $loyaltyPoint->customer_id = $pointDto->customerId;
        $loyaltyPoint->points = $pointDto->points;
        $loyaltyPoint->category = $pointDto->category;
        $loyaltyPoint->source()->associate($pointDto->source);
        $loyaltyPoint->save();
    }

    public function debit(PointDto $pointDto, bool $strict = true)
    {
        DB::transaction(function () use ($pointDto, $strict) {
            $balance = LoyaltyPoint::where('customer_id', $pointDto->customerId)
                ->lockForUpdate()->sum('points');
            if ($strict) {
                if ($balance < $pointDto->points) {
                    throw new ServiceException("Not Enough Points");
                } else if ($pointDto->source instanceof Order) {
                    $redeemable = PointsCalculator::redeemable($balance, $pointDto->source->total);
                    if ($redeemable < $pointDto->points) {
                        throw new ServiceException("You can only redeem $redeemable points");
                    }
                }
            }
            $loyaltyPoint = new LoyaltyPoint();
            $loyaltyPoint->customer_id = $pointDto->customerId;
            $loyaltyPoint->points = $pointDto->points * -1;
            $loyaltyPoint->category = $pointDto->category;
            $loyaltyPoint->source()->associate($pointDto->source);
            $loyaltyPoint->save();
        });
    }
}
