<?php

namespace App\Models;

use App\Models\Model;

class State extends Model
{
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
