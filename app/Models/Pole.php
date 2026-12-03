<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Un pôle regroupe plusieurs services (Chirurgie, Médecine, Femme-mère-enfant…).
 * Son nom est recopié sur chaque service, où il s’affiche.
 */
class Pole extends Model
{
    use HasArabicText;

    protected $fillable = ['name', 'name_ar', 'slug', 'sort_order'];

    protected static function booted(): void
    {
        static::updated(function (Pole $pole): void {
            if ($pole->wasChanged(['name', 'name_ar'])) {
                $pole->services()->update(['category' => $pole->name, 'category_ar' => $pole->name_ar]);
            }
        });
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->orderBy('name');
    }
}
