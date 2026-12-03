<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasArabicText;

    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'body', 'image', 'published_at', 'title_ar', 'category_ar', 'excerpt_ar', 'body_ar'];

    protected $casts = ['published_at' => 'date'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
