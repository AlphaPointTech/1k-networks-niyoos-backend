<?php

namespace App\Queries;

trait InventoryQueries
{
    public static function getAvailableInventoryLots($productId, $storeId)
    {
        return self::active()
            ->where('product_id', $productId)
            ->where('store_id', $storeId)
            ->where('quantity', '>', 0)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public static function getLatestInventoryLot($productId, $storeId)
    {
        return self::active()
            ->where('product_id', $productId)
            ->where('store_id', $storeId)
            ->orderBy('created_at', 'desc')
            ->first();
    }

    public static function getLotsByOrderItem($orderItemId)
    {
        return self::with(['transactions' =>  function($query) use($orderItemId){
            $query->where('source_type','order_item')
                ->where('source_id', $orderItemId);
        }])
        ->whereHas('transactions', function($query) use($orderItemId){
            $query->where('source_type','order_item')
                ->where('source_id', $orderItemId);
        })
        ->get();
    }
}
