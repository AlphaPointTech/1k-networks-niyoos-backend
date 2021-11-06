<?php

namespace App\Models\AppComponent;

use App\Models\AppImage;
use App\Models\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppObject extends Model
{
    use SoftDeletes;

    const TYPE_CATEGORY = "category";
    const TYPE_BANNER = "banner";

    protected $fillable = ['name', 'type', 'active'];

    public function images() {
        return $this->morphMany(AppImage::class, 'imageable');
    }

    public function AppComponentUnit() {
        return $this->morphOne(AppComponentUnit::class, 'unitable');
    }
}
