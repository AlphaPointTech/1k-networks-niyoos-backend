<?php

namespace App\Services\CoinMaster;

use App\Models\LoyaltyPoint;
use App\Models\Order;

class PointsCalculator
{
    public static function total(string $customerId): int
    {
        return LoyaltyPoint::where('customer_id', $customerId)->sum('points');
    }

    // POS: Rs 200 -> 1 point, App: Rs 100 -> 1 point
    public static function earning(int $amount, string $platform): int
    {
        if ($platform == Order::PLATFORM_POS) {
            return floor($amount / 200);
        } else if ($platform == Order::PLATFORM_CUSTOMER) {
            return floor($amount / 100);
        }
        return 0;
    }

    // min of 10% of order value and 50% of point value, and in multiple of 4
    public static function redeemable(int $points, int $amount): int
    {
        $maxPointsByAmount = self::fromValue($amount * 0.1);
        $maxPointsAllowed = $points * 0.5;
        $allowedPoints = min($maxPointsByAmount, $maxPointsAllowed);

        return $allowedPoints - ($allowedPoints % 4);
    }

    // 1 Rs = 4 points
    public static function value(int $points): int
    {
        return $points / 4;
    }

    public static function fromValue(int $amount): int
    {
        return round($amount * 4);
    }
}
