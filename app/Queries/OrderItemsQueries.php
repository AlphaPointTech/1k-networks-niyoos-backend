<?php


namespace App\Queries;


trait OrderItemsQueries
{
    public static function getOrderItemsByIntervalAndStore($fromDate, $toDate, $storeIds = [])
    {
        $query = self::whereBetween('created_at',[$fromDate, $toDate]);

        $query->whereHas("order", function($orderQuery) use ($storeIds) {
            if(!empty($storeIds))
            {
                return $orderQuery->whereIn('store_id', $storeIds);
            }
            else
            {
                // Exclude test stores from total stats
                $testStores = config('app.TEST_STORES');
                if(!empty($testStores))
                {
                    $testStores = explode(",", trim(config('app.TEST_STORES')));
                    return $orderQuery->whereNotIn('store_id', $testStores);
                }
            }
        });

        return $query->get();
    }
}
