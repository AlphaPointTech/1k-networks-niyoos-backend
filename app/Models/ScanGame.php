<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ScanGame extends Model
{
    use HasFactory;

    const DEMO = "demo";
    const LEVEL_1 = "l1";
    const LEVEL_2 = "l2";
    const LEVEL_3 = "l3";
    const LEVEL_4 = "l4";

    const ALLOWED_TIME = [
        self::DEMO => 15,
        self::LEVEL_1 => 8,
        self::LEVEL_2 => 6,
        self::LEVEL_3 => 4,
        self::LEVEL_4 => 2,
    ];

    const PRODUCTS_COUNT = [
        self::DEMO => 4,
        self::LEVEL_1 => 4,
        self::LEVEL_2 => 4,
        self::LEVEL_3 => 3,
        self::LEVEL_4 => 2,
    ];

    const RULES = [
        'Each game will be unlocked by completing it’s previous level.',
        'Each game should be completed within the specified timeline',
        'More level you complete, more savings you will get.',
        'On completing all the levels, you’ll be enrolled in a lucky draw which will run every week'
    ];

    const STATUS_IN_PROGRESS = "in_progress";
    const STATUS_ACTIVE = "active";
    const STATUS_INACTIVE = "inactive";
    const STATUS_WON = "won";
    const STATUS_FAILED = "failed";

    protected $fillable = ['level',
        'customer_id',
        'started_at',
        'ended_at',
        'expiry_at',
        'allowed_scan_time',
        'status'];

    public function scanGamePrize(){
        return $this->hasOne(ScanGamePrize::class);
    }
}
