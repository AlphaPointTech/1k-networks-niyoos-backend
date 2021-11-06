<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CommissionTagProduct extends Pivot
{
    protected $table = "commission_tag_product";

    protected $touches = ['product'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
