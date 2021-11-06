<?php

namespace App\Models;

use App\Models\Model;
use App\Queries\ProductQueries;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use ProductQueries;

    protected $casts = [
        'mrp' => 'float',
        'price' => 'float'
    ];

    public static $sortBy = [
        [
            'key' => 'new',
            'type' => 'Latest',
            'is_active' => false
        ],
        [
            'key' => 'min_price',
            'type' => 'Lowest Price',
            'is_active' => false
        ],
        [
            'key' => 'max_price',
            'type' => 'Highest Price',
            'is_active' => false
        ],
        [
            'key' => 'popular',
            'type' => 'Highest Popularity',
            'is_active' => false
        ],
        [
            'key' => 'relevance',
            'type' => 'Relevance',
            'is_active' => true
        ],
    ];

    public static function getSorts($request)
    {
        $sortBy = self::$sortBy;
        $isFound = false;
        foreach ($sortBy as $sort) {
            $isFound = ($request->sort_by === $sort['key']);
            $sort['is_active'] = ($request->sort_by === $sort['key']) || (!$isFound && $sort['key'] == 'relevance' && (empty($request->sort_by) || $request->sort_by == 'relevance'));
            $sorts[] = $sort;
        }
        return $sorts;
    }

    public function scopeActive($query)
    {
        return $query->where('products.status', 1);
    }

    public function scopeStoreFilter($query, $storeId)
    {
        return $query->whereHas('stores', function ($q) use ($storeId) {
            $q->where('stores.id', $storeId);
        });
    }

    public function scopeActiveStoreFilter($query, $storeId)
    {
        return $query->whereHas('stores', function ($q) use ($storeId) {
                $q->where('stores.id', $storeId)->where('product_store.status',1);
        });
    }

    public function scopeWithProductStore(Builder $query, string $storeId)
    {
        $query->with(['productStore' => function ($builder) use ($storeId) {
            $builder->where('store_id', $storeId);
        }]);
    }

    public function scopeWithInventory(Builder $query, string $storeId)
    {
        $query->withSum(['inventories' => function ($builder) use ($storeId) {
            $builder->active()->where('store_id', $storeId);
        }], 'quantity');
    }

    public function getDynamicPriceAttribute()
    {
        $price = $this->price;
        if (!empty($this->rule_price)) {
            $price = $this->rule_price;
        } else if ($this->relationLoaded('productStore') && !empty($this->productStore)) {
            $price = $this->productStore->price;
        }
        return $price;
    }

    public function productStore()
    {
        return $this->hasOne(ProductStore::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function taxGroup()
    {
        return $this->belongsTo(TaxGroup::class);
    }

    public function stores()
    {
        return $this->belongsToMany(Store::class)
            ->where('stores.status',1 )
            ->using(ProductStore::class)
            ->withPivot('price', 'fast_sale', 'preorder', 'wholesale_price', 'wholesale_moq', 'status', 'updated_at')
            ->withTimestamps();
    }


    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    public function getTotalInventoryByStore(string $storeId)
    {
        return $this->inventories()->active()->where('store_id', $storeId)->sum('quantity');
    }

    public function getStorePrice(string $storeId, bool $disableOffer = false)
    {
        $price = $this->price;
        if (!empty($this->rule_price) && !$disableOffer) {
            $price = $this->rule_price;
        } else if (!empty($storeId)) {
            $store = $this->stores->find($storeId);
            if (!empty($store)) {
                $price = $store->pivot->price;
            }
        }

        if(empty($price) || $price <= 0) {
            \Log::error("Invalid Retail Price for product $this->id: $this->name");
            if(empty($this->mrp)) {
                throw new \Exception("Invalid MRP Alert: $this->id: $this->name");
            }
            $price = $this->mrp;
        }

        return $price;
    }

    public function getWholesaleStorePrice(string $storeId)
    {
        $wholesalePrice = $this->wholesale_price;
        if (!empty($storeId)) {
            $store = $this->stores->wherePivot('status', 1)->find($storeId);
            if (!empty($store)) {
                $wholesalePrice = $store->pivot->wholesale_price;
            }
        }

        if(empty($wholesalePrice)) {
            throw new \Exception("Invalid Wholesale Price");
        }
        return $wholesalePrice;
    }

    public function vendors()
    {
        return $this->belongsToMany(Vendor::class)->withPivot('vendor_product_identifier');
    }

    public function fastTags()
    {
        return $this->belongsToMany(FastTag::class)->using(FastTagProduct::class);
    }

    public function commissionTags()
    {
        return $this->belongsToMany(CommissionTag::class)->using(CommissionTagProduct::class);
    }

    public function ntId()
    {
        return $this->hasOne(ProductVendor::class);
    }

    public function images()
    {
        return $this->morphMany(AppImage::class, 'imageable');
    }

    public function getNtIdAttribute()
    {
        return optional(DB::table('product_vendor')->where('product_id', $this->id)->first())->vendor_product_identifier;
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function scopePreorderFilter($query, $storeId)
    {
        return $query->whereHas('stores', function ($q) use ($storeId) {
            $q->where(['stores.id' =>  $storeId, 'product_store.preorder' => 1]);
        });
    }

    public function isPreOrder($storeId)
    {
        $store = $this->stores->find($storeId);
        if (!empty($store)) {
            $isPreOrder = $store->pivot->preorder;
        }
        return $isPreOrder ?? false;
    }

    public function getMaxAllowedQty()
    {
        $allowed = 5;
        if ($this->mrp < 50 && $this->mrp > 20) $allowed = 10;
        if ($this->mrp <= 20) $allowed = 20;

        return $allowed;
    }

    public function scopeTagFilter($query, $tagId)
    {
        return $query->whereHas('tags', function ($q) use ($tagId) {
            $q->where('tags.id', $tagId);
        });
    }

    //TODO: define logic to be used in system for product wholesaling
    public function isAllowedWholesale($storeId)
    {
    }

    public function getStorePivotData(int $storeId, string $fieldCode)
    {
        $store = $this->stores->where('id', $storeId)->first();
        $value = null;
        if(!empty($store)) {
            $value = $store->pivot->{$fieldCode};
        }

        return $value;
    }
}
