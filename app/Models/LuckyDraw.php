<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuckyDraw extends Model
{
    use HasFactory;

    protected $fillable = ['rule_id',
        'description',
        'status',
        'announcement_date',
        'start_date',
        'end_date'
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function rule()
    {
        return $this->belongsTo(Rule::class);
    }
}
