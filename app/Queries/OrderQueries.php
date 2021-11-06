<?php

namespace App\Queries;
use App\Models\Order;

trait OrderQueries
{
    public static function getStoreOrdersByInterval($storeId, $fromDate, $toDate)
    {
        $query = self::getLegitOrdersQuery($fromDate, $toDate, $storeId);
        return $query->get();
    }

    public static function getAppOrdersByInterval($storeId, $fromDate, $toDate)
    {
        $query = self::getAppOrdersQuery($fromDate, $toDate, $storeId);
        return $query->get();
    }

    public static function getDistinctCustomersForOrdersByInterval($fromDate, $toDate, $storeIds = [])
    {
        $query = self::getLegitOrdersQuery($fromDate, $toDate, $storeIds);
        return $query->distinct('customer_id')->where('customer_id', '!=', null)->count('customer_id');
    }

    private static function getLegitOrdersQuery($fromDate, $toDate, $storeIds)
    {
        $query = self::where('status', Order::STATUS_FULFILLED)
            ->whereBetween('invoiced_at', [$fromDate, $toDate]);

        $query = self::applyStoreFilter($query, $storeIds);
        $query = self::excludeTestStores($query);
        return $query;
    }

    private static function getAppOrdersQuery($fromDate, $toDate, $storeIds)
    {
        $query = self::where('platform', Order::PLATFORM_CUSTOMER)
//            ->where('status', Order::STATUS_FULFILLED)
            ->whereBetween('invoiced_at', [$fromDate, $toDate]);

        $query = self::applyStoreFilter($query, $storeIds);
        $query = self::excludeTestStores($query);
        return $query;
    }

    private static function applyStoreFilter($query, $storeIds)
    {
        if (!empty($storeIds)) {
            if (is_array($storeIds)) {
                $query->whereIn('store_id', $storeIds);
            } else {
                $query->where('store_id', $storeIds);
            }
        }
        return $query;
    }

    private static function excludeTestStores($query)
    {
        $testStores = config('app.TEST_STORES');
        if (!empty($testStores)) {
            $testStores = explode(",", trim(config('app.TEST_STORES')));
            $query->whereNotIn('store_id', $testStores);
        }

        return $query;
    }

}
