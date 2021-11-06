<?php

namespace App\Models;

use App\Models\Model;


class Role extends Model
{

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_role');
    }
}
