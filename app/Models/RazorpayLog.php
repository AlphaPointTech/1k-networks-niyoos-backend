<?php

namespace App\Models;

use App\Models\Model;

class RazorpayLog extends Model
{
		public function store()
		{
				return $this->belongsTo(Store::class);
		}
}
