<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Establishment extends Model
{
    use HasArabicText;

    protected $fillable = ['name', 'slug', 'address', 'phone', 'description', 'image', 'name_ar', 'address_ar', 'description_ar'];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
