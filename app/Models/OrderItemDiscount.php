<?php
namespace App\Models;

use App\Models\Model;

class OrderItemDiscount extends Model
{
    //Not need after rule engine implementation - 2 oct 2020
    // const TYPE_ORDER = "order";
    // const TYPE_ITEM = "item";

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function rule()
    {
        return $this->belongsTo(Rule::class);
    }
}
