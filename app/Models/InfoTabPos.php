<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfoTabPos extends Model
{
    protected $table = 'info_tab_pos';

    protected $fillable = ['status', 'link', 'valid_from', 'valid_to', 'store_id'];

    public function store ()
    {
        return $this->belongsTo(Store::class);
    }
}
