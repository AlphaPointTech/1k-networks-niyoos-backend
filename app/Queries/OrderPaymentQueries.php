<?php

namespace App\Queries;
use App\Models\OrderPayment;
use App\Models\Order;

trait OrderPaymentQueries
{
    public static function getCompletedPaymentsByStore($storeIds, $fromDate, $toDate)
    {
        $query = self::whereHas('order', function ($q) use($fromDate, $toDate) {
                        $q->where('status', Order::STATUS_FULFILLED)
                          ->whereBetween('invoiced_at', [$fromDate, $toDate]);
                    })
                    ->where('status', OrderPayment::STATUS_COMPLETED);

        $query = self::applyStoreFilter($query, $storeIds);
        $query = self::excludeTestStores($query);
        return $query->get();
    }

    private static function applyStoreFilter($query, $storeIds)
    {
        if (!empty($storeIds)) {
            if (is_array($storeIds)) {
                $query->whereHas('order', function ($q) use ($storeIds) { $q->whereIn('store_id', $storeIds); });
            } else {
                $query->whereHas('order', function ($q) use ($storeIds) { $q->where('store_id', $storeIds); });
            }
        }
        return $query;
    }

    private static function excludeTestStores($query)
    {
        $testStores = config('app.TEST_STORES');
        if (!empty($testStores)) {
            $testStores = explode(",", trim(config('app.TEST_STORES')));
            $query->whereHas('order', function ($q) use ($testStores) { $q->whereNotIn('store_id', $testStores); });
        }

        return $query;
    }
}
