<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use App\Models\Model;
use App\Queries\StoresQueries;

class Store extends Model
{
    use StoresQueries;

    public function chain()
    {
        return $this->belongsTo(Chain::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function latestOrder()
    {
        return $this->hasOne(Order::class)->orderBy('receipt_number', 'desc');
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class)->withTimestamps();
    }

    public function posUsers()
    {
        return $this->hasMany(PosUser::class);
    }

    public function scopeActive($q)
    {
        return $q->where("status", 1);
    }

    public function scopeStoreIds($q, $ids) {
        return $q->whereIn('id', $ids);
    }

    public function scopeConsumer($q)
    {
        return $q->where("status", 1)->whereHas('storeParam', function($query) {
            $query->where('app_enabled', 1);
        });
    }

    public function scopeNotIn($q, $storeIds)
    {
        return $q->whereNotIn("id", $storeIds);
    }

    public function scopeWithoutTestStores($q)
    {
        $testStores = config('app.TEST_STORES');
        if(!empty($testStores))
        {
            $testStores = explode(",", trim(config('app.TEST_STORES')));
            return $q->where('name', 'not like', '%Inventory%')->whereNotIn("id", $testStores);
        }
        return $q->where('name', 'not like', '%Inventory%');
  	}

  	public function scopeOrderByDistance($query, $lat, $lng)
    {
        $query->select(
            '*',
            DB::raw("
            (6371 * acos(
               cos( radians($lat) )
             * cos( radians( stores.latitude ) )
             * cos( radians( stores.longitude ) - radians($lng) )
             + sin( radians($lat) )
             * sin( radians( stores.latitude ) )
               ) )
             AS distance ")
        )
        ->orderByRaw('distance');
    }

    public function autoReplenishSchedule()
    {
        return $this->hasMany(AutoReplenishSchedule::class);
    }

    public function storeParam()
    {
        return $this->hasOne(StoreParam::class);
    }

    public function getPaymentQrAttribute()
    {
        return !empty($this->storeParam) && !empty($this->storeParam->payment_qr_code) ? storage_path('app/public/media/store/')."$this->id/". $this->storeParam->payment_qr_code : null;
    }

    public function audits()
    {
        return $this->hasMany(StockAudit::class);
    }

    public function isAppEnabled()
    {
        if (!$this->relationLoaded('storeParam'))  {
            throw new \Exception("Relation not loaded");
        }

        return $this->storeParam->app_enabled ?? 0;
    }

    public function isDeliveryEnabled()
    {
        if (!$this->relationLoaded('storeParam')) {
            throw new \Exception("Relation not loaded");
        }

        return ($this->storeParam->app_enabled ?? 0)&& ($this->storeParam->delivery_enabled ?? 0);
    }

    public function group_attributes(): HasMany
    {
        return $this->hasMany(StoreAttribute::class);
    }

    public function canActivate() {
        $attributeGroups = AttributeGroup::with('attributes')->get();

        $requiredAttributes = [];

        foreach ($attributeGroups as $group) {
            $attributes = $group->group_attributes;
            foreach ($attributes as $attribute) {
                if($attribute->is_required && $attribute->status) {
                    $requiredAttributes[] = $attribute->id;
                }
            }
        }

        $storeAttributes = $this->group_attributes;
        foreach ($requiredAttributes as $requiredAttribute) {
            if(empty($storeAttributes->where('attribute_id', $requiredAttribute)->first())) {
                return false;
            }
        }

        return true;
    }
}
