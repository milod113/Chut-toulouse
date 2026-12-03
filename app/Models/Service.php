<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasArabicText;

    protected $fillable = ['name', 'slug', 'category', 'description', 'phone', 'establishment_id', 'name_ar', 'category_ar', 'description_ar'];

    public function establishment(): BelongsTo
    {
        return $this->belongsTo(Establishment::class);
    }

    public function practitioners(): HasMany
    {
        return $this->hasMany(Practitioner::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
