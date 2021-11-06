<?php
namespace App\Models;

use App\Models\Model;

class OrderItemTax extends Model
{
    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}
