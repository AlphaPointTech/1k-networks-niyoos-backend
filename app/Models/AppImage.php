<?php

namespace App\Models;

use App\Helpers\Image;
use App\Models\Model;

class AppImage extends Model
{
    const TYPE_BACKGROUND = "background";
    const TYPE_HEADER = "header";
    const TYPE_FOOTER = "footer";
    const TYPE_MAIN = "main";

    protected $appends = ['full_path'];

    public function imageable() {
        $this->morphTo();
    }

    public function scopeLocalized($query) {
        return $query->where('locale', app()->getLocale());
    }

    public function getFullPathAttribute() {
        return Image::getSrc($this);
    }
}
