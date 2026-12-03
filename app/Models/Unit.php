<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    use HasArabicText;

    protected $fillable = ['chief_id', 'name', 'name_ar', 'description', 'description_ar', 'phone', 'sort_order'];

    public function chief(): BelongsTo
    {
        return $this->belongsTo(Practitioner::class, 'chief_id');
    }

    public function practitioners(): HasMany
    {
        return $this->hasMany(Practitioner::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
