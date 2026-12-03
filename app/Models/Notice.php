<?php

namespace App\Models;

use App\Models\Concerns\HasArabicText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Un avis publié par une direction : appel d’offres, concours, formation ou événement.
 */
class Notice extends Model
{
    use HasArabicText;

    /** kind => [titre de la page publique, nom de la route, sous-titre] */
    public const KINDS = [
        'tender' => ['Appels d’offres', 'tenders', 'Les appels d’offres et consultations de l’établissement.'],
        'competition' => ['Concours et recrutement', 'competitions', 'Les avis de concours et de recrutement.'],
        'training' => ['Formations et stages', 'trainings', 'Les formations et les stages proposés.'],
        'event' => ['Agenda', 'events', 'Les rendez-vous de l’hôpital.'],
    ];

    /** Décisions saisies à la main ; sans décision, l’état dépend de la date limite. */
    public const OUTCOMES = ['Attribué', 'Résultats publiés', 'Infructueux', 'Reporté', 'Annulé'];

    protected $fillable = [
        'reference', 'title', 'title_ar', 'description', 'description_ar', 'location', 'location_ar',
        'published_on', 'deadline', 'deadline_time', 'starts_on', 'ends_on', 'positions', 'outcome', 'file', 'result_file',
    ];

    protected $casts = ['published_on' => 'date', 'deadline' => 'date', 'starts_on' => 'date', 'ends_on' => 'date'];

    protected static function booted(): void
    {
        static::deleted(function (Notice $notice): void {
            Storage::disk('public')->delete(array_values(array_filter([$notice->file, $notice->result_file])));
        });
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    /**
     * Toujours à l’heure d’Algérie. Le jour limite, l’heure de clôture est respectée.
     */
    public function isClosed(): bool
    {
        $now = now('Africa/Algiers');

        if ($this->kind === 'event' || $this->kind === 'training') {
            $last = $this->ends_on ?? $this->starts_on;

            if ($this->deadline === null) {
                return $last !== null && $last->toDateString() < $now->toDateString();
            }
        }

        if ($this->deadline === null) {
            return false;
        }

        return $this->deadline->toDateString().' '.($this->deadline_time ?: '23:59') < $now->format('Y-m-d H:i');
    }

    public function state(): string
    {
        if ($this->outcome) {
            return $this->outcome;
        }

        if ($this->kind === 'event') {
            return $this->isClosed() ? 'Passé' : 'À venir';
        }

        return $this->isClosed() ? 'Clos' : 'Ouvert';
    }

    public function isActive(): bool
    {
        return in_array($this->state(), ['Ouvert', 'À venir', 'Reporté'], true);
    }
}
