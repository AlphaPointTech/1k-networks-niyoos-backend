<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class GroupStore extends Pivot
{
     protected $touches = ['product'];

     public function scopeActive($query)
     {
         return $query->where('status', 1);
     }

     public function group()
     {
         return $this->belongsTo(Group::class);
     }

     public function store()
     {
         return $this->belongsTo(Store::class);
     }
}
