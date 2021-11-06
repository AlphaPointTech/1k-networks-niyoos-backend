<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuckyDrawParticipant extends Model
{
    use HasFactory;

    protected $fillable = ['lucky_draw_id',
        'customer_id',
        'ticket_number'
    ];

    public function luckyDraw()
    {
        return $this->belongsTo(LuckyDraw::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
