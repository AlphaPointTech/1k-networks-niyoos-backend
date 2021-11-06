<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItemCommission extends Model
{
    protected $table = "order_item_commission";

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}
