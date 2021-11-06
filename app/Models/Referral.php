<?php

namespace App\Models;

use App\Models\Model;

class Referral extends Model
{
	public function customer()
    {
        return $this->belongsTo(Customer::class,'reference_id');
    }

	public function points()
	{
		return $this->morphMany(LoyaltyPoint::class, 'source');
	}

	//one user who is acquired
	public function referee()
	{
		return $this->belongsTo(Customer::class,'reference_id');
	}

	//one who referred the app to another user
	public function referrer()
	{
		return $this->belongsTo(Customer::class,'referral_id');
	}
}
