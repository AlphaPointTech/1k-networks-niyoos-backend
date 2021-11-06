<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScanGamePrize extends Model
{
    use HasFactory;

    protected $fillable = ['scan_game_id',
        'coupon_id'
    ];

    public function scanGame()
    {
        return $this->belongsTo(ScanGame::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
}
