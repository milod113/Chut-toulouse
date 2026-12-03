<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasArabicText;

    /** Du moins au plus urgent. */
    public const LEVELS = ['Information', 'Important', 'Urgent'];

    protected $fillable = ['message', 'message_ar', 'url', 'level', 'starts_on', 'ends_on', 'is_active'];

    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date', 'is_active' => 'boolean'];

    /**
     * Les annonces actives dont la période comprend aujourd’hui, à l’heure d’Algérie.
     *
     * @param  Builder<Announcement>  $query
     */
    public function scopeCurrent(Builder $query): void
    {
        $today = now('Africa/Algiers')->toDateString();

        $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_on')->orWhereDate('starts_on', '<=', $today))
            ->where(fn (Builder $q) => $q->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today));
    }

    public function isCurrent(): bool
    {
        return static::current()->whereKey($this->getKey())->exists();
    }
}
