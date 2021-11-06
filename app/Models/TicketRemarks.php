<?php

namespace App\Models;

use App\Models\Model;

class TicketRemarks extends Model
{

    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }

    public function user ()
    {
        return $this->belongsTo(User::class);
    }

}
