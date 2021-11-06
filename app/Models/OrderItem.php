<?php

namespace App\Models;

use App\Models\Model;
use App\Queries\OrderItemsQueries;
use App\Traits\Uuids;

class OrderItem extends Model
{
    use Uuids, OrderItemsQueries;

    public $incrementing = false;
    protected $keyType = 'string';

    const STATUS_HOLD = "hold";
    const STATUS_PENDING = "pending";
    const STATUS_CONFIRMED = "confirmed";
    const STATUS_FULFILLED = "fulfilled";
    const STATUS_CANCELLED = "cancelled";
    const STATUS_RETURNED = "returned";

    const SOURCE_MANUAL = "manual";
    const SOURCE_OFFER = "offer";

    const PLATFORM_POS = "pos";
    const PLATFORM_CUSTOMER = "customer";

    const TYPE_RETAIL = "retail";
    const TYPE_WHOLESALE = "wholesale";

    public function scopeDateInterval($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function taxes()
    {
        return $this->hasMany(OrderItemTax::class);
    }

    public function discounts()
    {
        return $this->hasMany(OrderItemDiscount::class);
    }

    public function inventoryTransaction()
    {
        return $this->morphMany(InventoryTransaction::class, 'source');
    }

    public function commission()
    {
        return $this->hasOne(OrderItemCommission::class);
    }

    public function parentItem()
    {
        return $this->belongsTo(OrderItem::class, 'parent_id', 'id');
    }

    public function rule()
    {
        return $this->hasOne(OrderItemRule::class);
    }
}
