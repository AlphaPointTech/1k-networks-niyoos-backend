<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SupportMessage extends Model
{
    public const STATUS_OPEN = 'open';
    public const STATUS_HOLD = 'hold';
    public const STATUS_CLOSED = 'closed';

    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';

    protected $guarded = ["updated_at"];
    protected $fillable = ["title", "message", "status", "created_at", "assigned_to", "customer_id", "store_id", "priority"];

    public function remarks(): HasMany
    {
        return $this->hasMany(SupportMessageRemark::class);
    }

    public function createdBy(): MorphTo
    {
        return $this->morphTo();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
