<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DirectionUnit extends Model
{
    use HasArabicText;

    protected $fillable = ['head_id', 'name', 'name_ar', 'description', 'description_ar', 'phone', 'sort_order'];

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function head(): BelongsTo
    {
        return $this->belongsTo(DirectionMember::class, 'head_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(DirectionMember::class);
    }
}
