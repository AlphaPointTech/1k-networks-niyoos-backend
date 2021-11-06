<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuckyDrawWinner extends Model
{
    use HasFactory;

    const STATUS_WON = 'won';
    const STATUS_LOST = 'lost';
    const STATUS_NOT_PARTICIPATED = 'not_participated';

    protected $fillable = [
        'lucky_draw_id',
        'customer_id',
        'ticket_number',
        'coupon_id'
    ];

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function luckyDraw()
    {
        return $this->belongsTo(LuckyDraw::class);
    }
}
