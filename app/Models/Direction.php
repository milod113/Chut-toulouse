<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Direction extends Model
{
    use HasArabicText;

    protected $fillable = [
        'name', 'name_ar', 'slug', 'sort_order', 'description', 'description_ar', 'missions', 'missions_ar',
        'location', 'location_ar', 'phone', 'email', 'reception_hours', 'reception_hours_ar', 'director_id',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function units(): HasMany
    {
        return $this->hasMany(DirectionUnit::class)->orderBy('sort_order')->orderBy('name');
    }

    public function members(): HasMany
    {
        return $this->hasMany(DirectionMember::class)->orderBy('last_name');
    }

    public function news(): HasMany
    {
        return $this->hasMany(Article::class)->orderByDesc('published_at');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class)->orderByDesc('year')->orderBy('title');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderByDesc('taken_on')->orderByDesc('id');
    }

    public function tenders(): HasMany
    {
        return $this->notices('tender');
    }

    public function competitions(): HasMany
    {
        return $this->notices('competition');
    }

    public function trainings(): HasMany
    {
        return $this->notices('training');
    }

    public function events(): HasMany
    {
        return $this->notices('event');
    }

    /**
     * Les avis d’une seule nature ; la nature est aussi renseignée à la création.
     */
    private function notices(string $kind): HasMany
    {
        return $this->hasMany(Notice::class)->withAttributes(['kind' => $kind])->latest('id');
    }

    public function director(): BelongsTo
    {
        return $this->belongsTo(DirectionMember::class, 'director_id');
    }
}
