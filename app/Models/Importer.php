<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class Importer extends Model
{
    const STATUS_PENDING = "pending";
    const STATUS_COMPLETED = "completed";
	  const STATUS_FAILED = "failed";

    public function users()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
