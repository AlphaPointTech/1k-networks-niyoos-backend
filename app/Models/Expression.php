<?php

namespace App\Models;

use App\Helpers\MorphTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model as IlluminateModel;

class Expression extends Model
{
    const MEDIUM_CONSUMER = 'consumer';
    const MEDIUM_POS = 'pos';

    const NAME_MEDIUM = "medium";
    const NAME_STORE = "store";
    const NAME_CUSTOMER = "customer";
    const NAME_DEVICE = "device";
    const NAME_COUPON = "coupon";

    const NAME_MRP = "mrp";
    const NAME_PRICE = "price";
    const NAME_QUANTITY = "quantity";
    const NAME_PRODUCT = "product";

    const NAME_TAG = "tag";
    const NAME_BRAND = "brand";
    const NAME_GROUP = "group";
    const NAME_CATEGORY = "category";

    const NAME_TOTAL_QUANTITY = "total_quantity";
    const NAME_TOTAL_AMOUNT = "total_amount";

    const NAME_CART_QUANTITY = "cart_quantity";
    const NAME_CART_AMOUNT = "cart_amount";

    const OPERATOR_EQUAL = "equal";
    const OPERATOR_UNEQUAL = "unequal";

    protected function newMorphTo(Builder $query, IlluminateModel $parent, $foreignKey, $ownerKey, $type, $relation)
    {
        return new MorphTo($query, $parent, $foreignKey, $ownerKey, $type, $relation);
    }

    public function attribute()
    {
        $valid = ['store', 'product', 'category', 'brand', 'tag', 'group'];
        return $this->morphTo('attribute', 'name', 'value')->addTypeConstraints($valid);
    }

    public function rule()
    {
        return $this->belongsTo(Rule::class);
    }

    public function scopeWhereNumber($query, $number)
    {
        $number = floatval($number);
        $query->whereRaw('cast(value as decimal) <= ?', [$number])
            ->where(function ($subQuery) use ($number) {
                $subQuery->whereNull('max_value')->orWhereRaw('cast(max_value as decimal) >= ?', [$number]);
            });
    }
}
