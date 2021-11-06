<?php

namespace App\Models;

use App\Models\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    const STATUS_HOLD = "hold";
    const STATUS_OPEN = "open";
    const STATUS_PENDING = "pending";
    const STATUS_RESOLVED = "resolved";
    const STATUS_CLOSED = "closed";

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function remarks (): HasMany
    {
        return $this->hasMany(TicketRemarks::class);
    }

    public function getNumberAttribute()
    {
        return "CS-".date("dm",strtotime($this->created_at))."-".$this->id;
    }

    public function images(): HasMany
    {
        return $this->hasMany(TicketImage::class);
    }
}
