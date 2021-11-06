<?php


namespace App\Models;


class OrderItemRule extends Model
{
    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function rule()
    {
        return $this->belongsTo(Rule::class);
    }
}
