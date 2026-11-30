<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'body', 'image', 'published_at'];

    protected $casts = ['published_at' => 'date'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
