<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Un repère du plan d’accès : pavillon, entrée, urgences, parking…
 */
class MapPoint extends Model
{
    use HasArabicText;

    /** Nature => libellé de la légende. L’ordre est celui de la légende. */
    public const KINDS = [
        'emergency' => 'Urgences',
        'entrance' => 'Entrées',
        'building' => 'Pavillons et bâtiments',
        'parking' => 'Parkings',
        'other' => 'Autres repères',
    ];

    protected $fillable = ['kind', 'name', 'name_ar', 'description', 'description_ar', 'x', 'y', 'sort_order'];

    protected $casts = ['x' => 'float', 'y' => 'float'];

    /**
     * Tous les repères, dans l’ordre de la légende, chacun avec son numéro sur le plan.
     *
     * @return Collection<int, MapPoint>
     */
    public static function numbered(): Collection
    {
        $order = array_flip(array_keys(self::KINDS));
        $points = static::orderBy('sort_order')->orderBy('id')->get()->sortBy(fn (MapPoint $point): int => $order[$point->kind] ?? 99)->values();

        return $points->each(fn (MapPoint $point, int $index) => $point->setAttribute('number', $index + 1));
    }

    public function isPlaced(): bool
    {
        return $this->x !== null && $this->y !== null;
    }
}
