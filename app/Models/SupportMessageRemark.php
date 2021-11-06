<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SupportMessageRemark extends Model
{
    public function supportMessage()
    {
        return $this->belongsTo(SupportMessage::class);
    }

    public function createdBy()
    {
        return $this->morphTo();
    }

    public function attachments()
    {
        return $this->hasMany(SupportMessageAttachment::class);
    }
}
