<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Establishment extends Model
{
    use HasArabicText;

    protected $fillable = ['name', 'slug', 'address', 'phone', 'description', 'image', 'name_ar', 'address_ar', 'description_ar', 'banner'];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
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
