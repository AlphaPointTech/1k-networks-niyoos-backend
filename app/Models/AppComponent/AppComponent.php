<?php

namespace App\Models\AppComponent;

use App\Models\AppImage;
use App\Models\Model;
use App\Models\Store;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppComponent extends Model
{
    use SoftDeletes;
    
    const TYPE_GRID = "grid";
    const TYPE_PRODUCT_GRID = "product_grid";
    const TYPE_CAROUSEL = "carousel";

    const PAGE_HOME = "home";
    const PAGE_OFFERS = "offers";
    const PAGE_1KMALL = "1kmall";

    protected $dates = [
        'valid_from', 'valid_to'
    ];

    protected $fillable = [
        'name', 'slug', 'type', 'page', 'rows', 'columns', 'order', 'store_id', 'active', 'valid_to', 'valid_from',
        'orientation', 'duration'
    ];

    public function store() {
        return $this->hasOne(Store::class, 'id', 'store_id');
    }

    public function units() {
        return $this->hasMany(AppComponentUnit::class, 'component_id');
    }

    public function images() {
        return $this->morphMany(AppImage::class, 'imageable');
    }

    public function scopeActive($query) {
        return $query->where('active', 1);
    }

    public function scopeValid($query) {
        return $query->where('valid_from', '<=', date('Y-m-d'))->where('valid_to', '>=', date('Y-m-d'))->orWhere('valid_from', null)->orWhere('valid_to', null);
    }

    public function scopePage($query, $page) {
        return $query->where('page', $page);
    }

    public function getRowsCountAttribute() {
        if($this->type === self::TYPE_PRODUCT_GRID || $this->type === self::TYPE_CAROUSEL)
            return 1;
        return $this->rows;
    }

    public function getColumnsCountAttribute() {
        if($this->type === self::TYPE_PRODUCT_GRID || $this->type === self::TYPE_CAROUSEL)
            return $this->units->count();
        return $this->columns;
    }
}
