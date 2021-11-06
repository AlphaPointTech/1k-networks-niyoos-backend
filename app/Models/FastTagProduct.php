<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class FastTagProduct extends Pivot
{
     protected $touches = ['product'];

     public function product()
     {
         return $this->belongsTo(Product::class);
     }
}
