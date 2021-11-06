<?php

namespace App\Models;

class AutoReplenishSchedule extends Model
{
    protected $table = 'auto_replenish_schedule';

    public function store()
    {
      return $this->belongsTo(Store::class);
    }
}
