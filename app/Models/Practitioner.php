<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Practitioner extends Model
{
    use HasArabicText;

    /** Catégorie de personnel => titre de la liste sur le site. */
    public const CATEGORIES = [
        'Médical' => 'Personnel médical',
        'Paramédical' => 'Personnel paramédical',
        'Autre' => 'Autre personnel',
    ];

    /** Fonctions proposées à la saisie. Toute autre fonction reste possible. */
    public const ROLES = [
        'Professeur',
        'Maître de conférences A',
        'Maître de conférences B',
        'Maître assistant',
        'Praticien spécialiste',
        'Médecin généraliste',
        'Résident',
        'Interne',
        'Surveillant médical chef',
        'Infirmier de santé publique',
        'Infirmier anesthésiste',
        'Instrumentiste',
        'Aide-soignant',
        'Kinésithérapeute',
        'Ergothérapeute',
        'Orthophoniste',
        'Orthoprothésiste',
        'Manipulateur en imagerie médicale',
        'Secrétaire médicale',
        'Psychologue',
        'Assistant social',
        'Agent administratif',
        'Brancardier',
        'Agent de service',
    ];

    protected $fillable = ['category', 'first_name', 'last_name', 'title', 'specialty', 'service_id', 'unit_id', 'role', 'role_ar', 'photo', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean'];

    protected static function booted(): void
    {
        static::updating(function (Practitioner $practitioner): void {
            // Une personne qui change de service quitte son unité et ses fonctions de chef.
            if ($practitioner->isDirty('service_id')) {
                $practitioner->unit_id = null;
                Service::where('chief_id', $practitioner->id)->update(['chief_id' => null]);
                Unit::where('chief_id', $practitioner->id)->update(['chief_id' => null]);
            }
        });

        static::deleted(function (Practitioner $practitioner): void {
            if ($practitioner->photo) {
                Storage::disk('public')->delete($practitioner->photo);
            }
        });
    }

    /**
     * Seules les personnes qui ont donné leur accord apparaissent sur le site public.
     *
     * @param  Builder<Practitioner>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    /**
     * La fonction dans la langue affichée : la saisie arabe, sinon la traduction d’une fonction proposée.
     */
    public function displayRole(): string
    {
        if (blank($this->role)) {
            return __((string) $this->specialty);
        }

        return app()->isLocale('ar') && blank($this->role_ar) ? __($this->role) : $this->localized('role');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->title} {$this->first_name} {$this->last_name}");
    }
}
