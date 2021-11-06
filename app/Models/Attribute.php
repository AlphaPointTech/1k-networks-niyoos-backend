<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attribute extends Model
{
    public const TYPE_COMMERCIAL = 'commercial';
    public const TYPE_PHYSICAL = 'physical';

    public const INPUT_TYPE_STRING = 'string';
    public const INPUT_TYPE_NUMBER = 'number';
    public const INPUT_TYPE_RADIO = 'radio';
    public const INPUT_TYPE_MULTI_SELECT = 'multi-select';
    public const INPUT_TYPE_SINGLE_SELECT = 'single-select';


    public function attributeGroup(): BelongsTo
    {
        return $this->belongsTo(AttributeGroup::class);
    }

    public function storeAttributes(): HasMany
    {
        return $this->hasMany(StoreAttribute::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function setDefaultValueAttribute($value)
    {
        $this->attributes['default_value'] = json_encode(explode(',', $value));
    }

    public function getDefaultValueAttribute($value)
    {
        return !empty(trim($value)) ? implode(", ", json_decode($value)) : '';
    }
}
