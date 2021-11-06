<?php

namespace App\Models;

use DateTime;
use DateTimeZone;
use Illuminate\Database\Eloquent\Builder;

class Rule extends Model
{
    const TYPE_ORDER = "order";
    const TYPE_PRODUCT = "product";
    const TYPE_PRICING = "pricing";

    const MODE_AUTO = "auto";
    const MODE_COUPON = "coupon";

    public function scopeIsActive($query)
    {
        $currentDateTime = (new DateTime("now", new DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
        $query->where('rules.status', 1)->where('rules.start_at', '<=', $currentDateTime)
            ->where(function ($subQuery) use ($currentDateTime) {
                $subQuery->whereNull('rules.end_at')->orWhere('rules.end_at', '>=', $currentDateTime);
            });
    }

    public function scopeIsUnderTotalLimit($query)
    {
        $query->where(function (Builder $groupQuery) {
            $groupQuery->whereNull('total_limit')
                ->orWhereRaw("(
                    select count(distinct oi.order_id) as orders_count from order_item_discounts oid
                        join order_items oi on oid.order_item_id=oi.id and oi.status!=?
                        where oid.rule_id=rules.id
                ) < total_limit", [OrderItem::STATUS_CANCELLED]);
        });
    }

    public function scopeIsUnderStoreLimit($query, $storeId)
    {
        $query->where(function (Builder $groupQuery) use ($storeId) {
            $groupQuery->whereNull('store_limit')
                ->orWhereRaw("(
                    select count(*) as orders_count from orders o
                        where o.store_id=? and exists (
                            select oi.id from order_items oi
                            join order_item_discounts oid on oid.order_item_id=oi.id and oi.status!=?
                            where oi.order_id=o.id and oid.rule_id=rules.id
                        )
                ) < store_limit", [$storeId, OrderItem::STATUS_CANCELLED]);
        });
    }

    public function scopeIsUnderUserLimit($query, $customerId)
    {
        $query->where(function (Builder $groupQuery) use ($customerId) {
            $groupQuery->whereNull('user_limit')
                ->orWhereRaw("(
                    select count(*) as orders_count from orders o
                        where o.customer_id=? and exists (
                            select oi.id from order_items oi
                            join order_item_discounts oid on oid.order_item_id=oi.id and oi.status!=?
                            where oi.order_id=o.id and oid.rule_id=rules.id
                        )
                ) < user_limit", [$customerId, OrderItem::STATUS_CANCELLED]);
        });
    }

    public function scopeIsUnderDeviceLimit($query, $deviceId)
    {
        $query->where(function (Builder $groupQuery) use ($deviceId) {
            $groupQuery->whereNull('device_limit')
                ->orWhereRaw("(
                    select count(distinct om.order_id) as orders_count from order_metas om
                        where om.device_id=? and exists (
                            select o.id from orders o
                            join order_items oi on oi.order_id=o.id and oi.status!=?
                            join order_item_discounts oid on oid.order_item_id=oi.id
                            where oi.order_id=o.id and oid.rule_id=rules.id and o.id=om.order_id
                        )
                ) < device_limit", [$deviceId, OrderItem::STATUS_CANCELLED]);
        });
    }

    public function scopeIsValidForCoupon($query, $code, string $customerId)
    {
        $query->where(function ($subQuery) use ($code, $customerId) {
            $subQuery->where('mode', Rule::MODE_AUTO);
            if (!empty($code)) {
                $subQuery->orWhere(function ($modeCouponQuery) use ($code, $customerId) {
                    $modeCouponQuery->where('mode', Rule::MODE_COUPON)
                        ->whereHas('coupons', function ($couponQuery) use ($code, $customerId) {
                            $couponQuery->active()->forCustomer($customerId)->where('code', $code);
                        });
                });
            }
        });
    }

    public function scopeWhereValid($query, string $name, $value, $isNumber = false)
    {
        $query->where(function ($groupQuery) use ($name, $value, $isNumber) {
            $groupQuery->whereDoesntHave('expressions', function ($subQuery) use ($name) {
                $subQuery->where('name', $name)->where('operator', 'equal');
            });
            if ($value) {
                $groupQuery->orWhereHas('expressions', function ($subQuery) use ($name, $value, $isNumber) {
                    $subQuery->where('name', $name)->where('operator', 'equal');
                    if ($isNumber) {
                        $subQuery->whereNumber($value);
                    } else {
                        $subQuery->whereIn('value', is_array($value) ? $value : [$value]);
                    }
                });
            }
        });
    }

    public function getAttributesAttribute()
    {
        $attributes = $this->expressions->groupBy('name');
        $attributes->transform(fn ($expressions) => $expressions->groupBy('operator'));
        return $attributes;
    }

    public function expressions()
    {
        return $this->hasMany(Expression::class);
    }

    public function orderItems()
    {
        return $this->belongsToMany(OrderItem::class, 'order_item_discounts');
    }

    public function coupons()
    {
        return $this->hasMany(Coupon::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function actions()
    {
        return $this->hasMany(Action::class);
    }
}
