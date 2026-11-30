<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeCard extends Model
{
    protected $fillable = ['title', 'url', 'image', 'color', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
