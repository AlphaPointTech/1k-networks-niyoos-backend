<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVendor extends Model
{
    protected $table = 'product_vendor';

    public function scopeProductIds($q, $ids) {
        return $q->whereIn('product_id', $ids);
    }
}
