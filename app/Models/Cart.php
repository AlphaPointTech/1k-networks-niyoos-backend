<?php

namespace App\Models;

use App\Models\Model;
use App\Models\Customer;

class Cart extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $casts = [
        'subtotal' => 'float',
        'discount' => 'float',
        'tax' => 'float',
        'rounded' => 'float',
        'total' => 'float',
    ];

    const SHIPPING_MODE_PICKUP = 'pickup';
    const SHIPPING_MODE_DELIVERY = 'delivery';

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function shippingAddress()
    {
        return $this->belongsTo(CustomerAddress::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getMappedItemsAttribute()
    {
        $mappedItems = collect([]);
        if ($this->relationLoaded('items')) {
            foreach ($this->items as $item) {
                if (empty($item->parent_id) && $item->source != CartItem::SOURCE_OFFER) {
                    $item->offer_items = $this->items->where('parent_id', $item->id);
                    $mappedItems->push($item);
                }
            }
        }
        return $mappedItems;
    }

    public function getOfferItemsAttribute()
    {
        if ($this->relationLoaded('items')) {
            return $this->items->filter(fn ($item) => empty($item->parent_id)
                && $item->source == CartItem::SOURCE_OFFER);
        }
        return collect([]);
    }

    public function getValidAttribute($value)
    {
        return !!$value && $this->items->isNotEmpty();
    }

    public function getHashAttribute()
    {
        $payload = [
            'total' => $this->total,
            'quantity' => $this->items->sum('quantity')
        ];
        return md5(json_encode($payload));
    }
}
