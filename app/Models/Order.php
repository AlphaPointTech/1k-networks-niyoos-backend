<?php

namespace App\Models;

use App\Queries\OrderQueries;
use App\Traits\Uuids;
use Carbon\Carbon;

class Order extends Model
{
    use Uuids, OrderQueries;

    public $incrementing = false;
    protected $keyType = 'string';

    const STATUS_HOLD = "hold";
    const STATUS_PENDING = "pending";
    const STATUS_PENDING_PAYMENT = "pending_payment";
    const STATUS_CONFIRMED = "confirmed";
    const STATUS_FULFILLED = "fulfilled";
    const STATUS_CANCELLED = "cancelled";

    const SHIPPING_MODE_PICKUP = 'pickup';
    const SHIPPING_MODE_DELIVERY = 'delivery';

    const PLATFORM_POS = "pos";
    const PLATFORM_CUSTOMER = "customer";

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function points()
    {
        return $this->morphMany(LoyaltyPoint::class, 'source');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(OrderPayment::class);
    }

    public function syncedOrder() {
        return $this->hasOne(SyncedOrder::class, 'order_id' ,'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(PosUser::class, 'created_by');
    }

    public function modifiedItems()
    {
        return $this->hasMany(OrderItem::class)->where('status', OrderItem::STATUS_CANCELLED);
    }

    public function nonCancelledItems()
    {
        return $this->hasMany(OrderItem::class)->where('status', '!=', OrderItem::STATUS_CANCELLED);
    }

    public function canUpdate()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    public function scopeCustomerActiveOrders($query, Customer $customer)
    {
        $query->where('customer_id', $customer->id)->whereNotIn('status', [self::STATUS_FULFILLED, self::STATUS_CANCELLED]);
    }

    public function scopeCustomerPastOrders($query, Customer $customer)
    {
        $query->where('customer_id', $customer->id)->whereIn('status', [self::STATUS_FULFILLED, self::STATUS_CANCELLED]);
    }

    public function scopeNewMallOrdersByDate($query, Carbon $date) {
        $query->where('ref_id', 'LIKE', 'O1KM%')->whereIn('status', [self::STATUS_HOLD, self::STATUS_PENDING])
            ->whereDate('created_at', $date);
    }

    public function shippingAddress()
    {
        return $this->belongsTo(OrderAddress::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function canCancel()
    {
        $this->loadMissing('payments');
        if ($this->payments->where('method', OrderPayment::METHOD_ONLINE)
            ->where('status', OrderPayment::STATUS_COMPLETED)->isNotEmpty()
        ) {
            return false;
        }

        //only pending order
        if (!in_array($this->status, [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])) {
            return false;
        }

        return true;
    }

    public function getShippingModeAttribute()
    {
        return $this->shipping_address_id ? self::SHIPPING_MODE_DELIVERY : self::SHIPPING_MODE_PICKUP;
    }

    public function meta()
    {
        return $this->hasMany(OrderMeta::class);
    }

    public function isMallOrder()
    {
        return preg_match("/O1KM/", $this->ref_id);
    }
}
