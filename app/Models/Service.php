<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    use HasArabicText;

    protected $fillable = ['name', 'slug', 'category', 'description', 'phone', 'establishment_id', 'name_ar', 'category_ar', 'description_ar', 'banner', 'chief_id', 'missions', 'missions_ar', 'location', 'location_ar', 'email', 'consultation_hours', 'consultation_hours_ar', 'beds'];

    public function establishment(): BelongsTo
    {
        return $this->belongsTo(Establishment::class);
    }

    public function practitioners(): HasMany
    {
        return $this->hasMany(Practitioner::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class)->orderBy('sort_order')->orderBy('name');
    }

    public function acts(): HasMany
    {
        return $this->hasMany(Act::class)->orderBy('name');
    }

    public function works(): HasMany
    {
        return $this->hasMany(Work::class)->orderByDesc('year')->orderBy('title');
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class)->orderByDesc('year')->orderBy('title');
    }

    public function chief(): BelongsTo
    {
        return $this->belongsTo(Practitioner::class, 'chief_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderByDesc('taken_on')->orderByDesc('id');
    }

    public function bannerUrl(): ?string
    {
        return $this->banner ? asset('storage/'.$this->banner) : null;
    }

    /**
     * Supprimé avec ses photos et sa bannière, fichiers compris.
     */
    public function deleteWithFiles(): void
    {
        $this->photos->each->delete();
        Storage::disk('public')->delete(array_filter([$this->banner]));
        $this->delete();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
