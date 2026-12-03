<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Menu principal : rubrique > colonne > lien. La barre du haut ne contient que des liens.
 */
class MenuItem extends Model
{
    use HasArabicText;

    public const MAIN = 'main';

    public const TOP = 'top';

    protected $fillable = ['parent_id', 'location', 'label', 'label_ar', 'url', 'sort_order'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @param  Builder<MenuItem>  $query
     */
    public function scopeRoots(Builder $query, string $location): void
    {
        $query->where('location', $location)->whereNull('parent_id')->orderBy('sort_order')->orderBy('id');
    }

    /**
     * « section », « column » ou « link », selon la place dans le menu.
     */
    public static function kind(string $location, ?self $parent): string
    {
        if ($location === self::TOP) {
            return 'link';
        }

        return match (true) {
            $parent === null => 'section',
            $parent->parent_id === null => 'column',
            default => 'link',
        };
    }
}
