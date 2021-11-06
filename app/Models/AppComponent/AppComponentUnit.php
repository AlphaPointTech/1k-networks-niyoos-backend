<?php

namespace App\Models\AppComponent;

use App\Models\AppImage;
use App\Models\Model;
use App\Models\Store;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppComponentUnit extends Model
{
    use SoftDeletes;

    const TYPE_PRODUCT = "product";
    /*const TYPE_BRAND = "brand";
    const TYPE_CATEGORY = "category";*/
    const TYPE_OBJECT = "object";

    protected $dates = [
        'valid_from', 'valid_to'
    ];

    protected $fillable = [
        'component_id', 'unitable_type', 'unitable_id', 'type', 'order', 'store_id', 
        'active', 'valid_to', 'valid_from', 'deeplink', 'ratio_x', 'ratio_y',
        'width'
    ];

    public function component() {
        return $this->belongsTo(AppComponent::class);
    }

    public function unitable() {
        return $this->morphTo();
    }

    public function images() {
        return $this->morphMany(AppImage::class, 'imageable');
    }
        
    public function store() {
        return $this->hasOne(Store::class, 'id', 'store_id');
    }

    public function scopeValid($query) {
        return $query->where('valid_from', '<=', date('Y-m-d'))->where('valid_to', '>=', date('Y-m-d'))->orWhere('valid_from', null)->orWhere('valid_to', null);
    }

    public function scopeActive($query) {
        return $query->where('active', 1);
    }
}
