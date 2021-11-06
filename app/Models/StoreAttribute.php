<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreAttribute extends Model
{
    protected $fillable = ['store_id', 'attribute_id'];

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(Attribute::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function setValueAttribute($value)
    {
        $this->attributes['value'] = json_encode(explode(',', $value));
    }

    public function getValueAttribute($value)
    {
        return !empty(trim($value)) ? implode(", ", json_decode($value)) : '';
    }
}
