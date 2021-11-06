<?php

namespace App\Models;

class Action extends Model
{
    const TYPE_PERCENTAGE = "percentage";
    const TYPE_FLAT = "flat";
    const TYPE_FLAT_PER_ITEM = "flat_per_item";
    const TYPE_FREE = "free";
    const TYPE_NEW_PRICE = "new_price";
    const TYPE_MARGIN_FLAT = "margin_flat";
    const TYPE_MARGIN_PERCENTAGE = "margin_percentage";

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
