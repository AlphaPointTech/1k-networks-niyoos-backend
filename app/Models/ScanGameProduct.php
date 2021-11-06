<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScanGameProduct extends Model
{
    use HasFactory;

    protected $fillable = ['scan_game_id',
        'store_id',
        'product_id',
        'scanned_at'];

    public function scanGame(){
        return $this->belongsTo(ScanGame::class);
    }

    public function product(){
        return $this->belongsTo(Product::class);
    }
}
