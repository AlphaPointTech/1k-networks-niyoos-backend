<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductStore extends Pivot
{
     protected $touches = ['product'];

     public function scopeActive($query)
     {
         return $query->where('status', 1);
     }

     public function product()
     {
         return $this->belongsTo(Product::class);
     }
}
