<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    public function creator()
    {
        return $this->morphTo();
    }

    public function getStoreFeedbacks ()
    {

    }
}
