<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class asset_category extends Model
{
    protected $fillable = [
        'name',
        'type',
        'is_root',
        'label',
        'root_id'
    ];
}
