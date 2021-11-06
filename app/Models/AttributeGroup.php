<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttributeGroup extends Model
{

    public function attributes(): HasMany
    {
        return $this->hasMany(Attribute::class);
    }

    public function group_attributes(): HasMany
    {
        return $this->hasMany(Attribute::class);
    }
}
