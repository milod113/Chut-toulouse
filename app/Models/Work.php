<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Work extends Model
{
    use HasArabicText;

    protected $fillable = ['unit_id', 'title', 'title_ar', 'type', 'status', 'year', 'description', 'description_ar'];

    public const TYPES = ['Recherche', 'Projet', 'Thèse'];

    public const STATUSES = ['En cours', 'Terminé'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
