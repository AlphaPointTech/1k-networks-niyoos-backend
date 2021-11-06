<?php

namespace App\Models;

use App\Models\Model;
use DateTime;
use DateTimeZone;

class StockAudit extends Model
{
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function scopeActive($query)
    {
        return $query->whereRaw('start_at <= now() and (ended_at is null or ended_at >= now())');
    }

    public function items()
    {
        return $this->hasMany(StockAuditItem::class);
    }

    public function getStartAtLocalAttribute()
    {
        return (new DateTime($this->start_at))
            ->setTimezone(new DateTimeZone(config('app.timezone_local')))
            ->format("d-m-Y h:i a");
    }

    public function getEndedAtLocalAttribute()
    {
        return (new DateTime($this->ended_at))
            ->setTimezone(new DateTimeZone(config('app.timezone_local')))
            ->format("d-m-Y h:i a");
    }
}
