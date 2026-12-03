<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Une modification proposée par un chef de service. Rien ne change sur le site avant son approbation.
 * Les fichiers envoyés restent sur le disque privé en attendant.
 */
class ChangeRequest extends Model
{
    /** Valeur de « section » pour la fiche du service elle-même. */
    public const PRESENTATION = 'service';

    public const SECTIONS = [
        self::PRESENTATION => 'Présentation',
        'members' => 'Équipe',
        'news' => 'Actualités',
        'documents' => 'Documents',
        'photos' => 'Galerie',
        'tenders' => 'Appels d’offres',
        'competitions' => 'Concours et recrutement',
        'trainings' => 'Formations et stages',
        'events' => 'Agenda',
        'units' => 'Unités',
        'practitioners' => 'Personnel',
        'acts' => 'Actes',
        'works' => 'Travaux',
        'publications' => 'Publications',
        'guides' => 'Guides patients',
    ];

    /** Champs rattachant une fiche à une autre : nom du champ => relation du propriétaire. */
    private const LINKS = ['unit_id' => 'units', 'chief_id' => 'practitioners', 'direction_unit_id' => 'units', 'head_id' => 'members', 'director_id' => 'members'];

    public const ACTIONS = ['create' => 'Ajout', 'update' => 'Modification', 'delete' => 'Suppression'];

    public const STATUSES = ['pending' => 'En attente', 'approved' => 'Approuvée', 'rejected' => 'Refusée'];

    protected $fillable = ['direction_id', 'service_id', 'user_id', 'section', 'record_id', 'action', 'subject', 'payload', 'files', 'summary', 'status', 'reason', 'reviewed_at'];

    protected $casts = ['payload' => 'array', 'files' => 'array', 'summary' => 'array', 'reviewed_at' => 'datetime'];

    protected static function booted(): void
    {
        static::deleted(fn (ChangeRequest $change) => $change->discardFiles());
    }

    /**
     * @param  Builder<ChangeRequest>  $query
     */
    public function scopePending(Builder $query): void
    {
        $query->where('status', 'pending');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    /**
     * Le service ou la direction que la demande modifie.
     */
    public function owner(): Service|Direction
    {
        return $this->direction_id ? $this->direction : $this->service;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * La fiche visée, toujours cherchée à travers son service ou sa direction.
     */
    public function target(): ?Model
    {
        if ($this->section === self::PRESENTATION) {
            return $this->owner();
        }

        return $this->record_id ? $this->owner()->{$this->section}()->find($this->record_id) : null;
    }

    /**
     * Applique la modification. Renvoie false si la fiche visée n’existe plus.
     */
    public function approve(): bool
    {
        if ($this->action !== 'create' && $this->target() === null) {
            $this->reject('L’élément concerné n’existe plus.');

            return false;
        }

        DB::transaction(function (): void {
            $target = $this->target();

            if ($this->action === 'delete') {
                $target->delete();
            } else {
                $data = [...$this->payloadWithValidLinks(), ...$this->publishFiles($target)];
                $this->action === 'create' ? $this->owner()->{$this->section}()->create($data) : $target->update($data);
            }

            $this->update(['status' => 'approved', 'files' => null, 'reviewed_at' => now()]);
        });

        return true;
    }

    public function reject(?string $reason = null): void
    {
        $this->discardFiles();
        $this->update(['status' => 'rejected', 'files' => null, 'reason' => $reason, 'reviewed_at' => now()]);
    }

    public function discardFiles(): void
    {
        Storage::disk('local')->delete(array_values($this->files ?? []));
    }

    /**
     * Une unité ou un responsable supprimé depuis la demande ne doit pas être rattaché.
     *
     * @return array<string, mixed>
     */
    private function payloadWithValidLinks(): array
    {
        $data = $this->payload ?? [];

        foreach (self::LINKS as $field => $relation) {
            if (! empty($data[$field]) && ! $this->owner()->{$relation}()->whereKey($data[$field])->exists()) {
                $data[$field] = null;
            }
        }

        return $data;
    }

    /**
     * Déplace les fichiers approuvés du disque privé vers le disque public.
     *
     * @return array<string, string>
     */
    private function publishFiles(?Model $target): array
    {
        $published = [];

        foreach ($this->files ?? [] as $field => $path) {
            $destination = $this->section.'/'.basename($path);
            Storage::disk('public')->writeStream($destination, Storage::disk('local')->readStream($path));
            Storage::disk('local')->delete($path);

            if ($this->action === 'update' && $target?->getAttribute($field)) {
                Storage::disk('public')->delete($target->getAttribute($field));
            }

            $published[$field] = $destination;
        }

        return $published;
    }
}
