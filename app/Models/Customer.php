<?php

namespace App\Models;

use App\Models\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Auth\Authenticatable;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Support\Facades\DB;
use App\Traits\Uuids;

class Customer extends Model implements AuthenticatableContract, AuthorizableContract, JWTSubject
{
    use Authenticatable, Authorizable, Uuids;
    public $incrementing = false;
    protected $keyType = 'string';

  	const SOURCE_APP = "app";
  	const SOURCE_POS = "pos";

    const TYPE_B2B = "b2b";
    const TYPE_B2C = "b2c";

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function coupons()
    {
        return $this->hasMany(CouponCustomer::class);
    }

    public function addresses()
    {
        return $this->hasMany(CustomerAddress::class);
    }

    public function getNameAttribute()
    {
        return $this->first_name." ".$this->last_name;
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function points()
    {
      return $this->hasMany(LoyaltyPoint::class)->orderBy('created_at','ASC');
    }

    public function getBalancePointsAttribute()
    {
        if ($this->relationLoaded('points')) {
            return $this->points->sum('points');
        }
        return 0;
    }

    public function getEarnedPointsAttribute()
    {
        if ($this->relationLoaded('points')) {
            return $this->points->where('points','>',0)->sum('points');
        }
        return 0;
    }

    public function getRedeemedPointsAttribute()
    {
        if ($this->relationLoaded('points')) {
            return abs($this->points->where('points','<',0)->sum('points'));
        }
        return 0;
    }

    public function stores()
    {
        return $this->belongsToMany(Store::class)->withTimestamps();
    }

    public function referral()
    {
        return $this->hasOne(Referral::class, "reference_id");
    }

    public function feedbacks()
    {
        return $this->morphMany(Feedback::class, 'creator');
    }

    public function devices()
    {
        return $this->hasMany(CustomerDevice::class);
    }

    public function scopeStoreFilter($query, $storeId)
    {
        return $query->whereHas('stores', function($q) use($storeId) {
            $q->where('id', $storeId);
        });
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }


    public function isAllowedWholesale()
    {
        return $this->type == self::TYPE_B2B;
    }


    /**
     * @return HasMany
     *
     * Returns all the tickets assigned to Customer
     */
    public function associatedSupportMessages(): HasMany
    {
        return $this->hasMany(SupportMessage::class);
    }

    /**
     * @return MorphMany
     *
     * Returns all the remarks made by customer on tickets.
     */
    public function supportMessageRemarks(): MorphMany
    {
        return $this->morphMany(SupportMessageRemark::class,'createdBy');
    }


    /**
     * @return MorphMany
     *
     * Returns all the customer created tickets
     */
    public function supportMessages(): MorphMany
    {
        return $this->morphMany(SupportMessage::class,'createdBy');
    }
}
