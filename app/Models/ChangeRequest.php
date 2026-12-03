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
        'units' => 'Unités',
        'practitioners' => 'Personnel',
        'acts' => 'Actes',
        'works' => 'Travaux',
        'publications' => 'Publications',
    ];

    public const ACTIONS = ['create' => 'Ajout', 'update' => 'Modification', 'delete' => 'Suppression'];

    public const STATUSES = ['pending' => 'En attente', 'approved' => 'Approuvée', 'rejected' => 'Refusée'];

    protected $fillable = ['service_id', 'user_id', 'section', 'record_id', 'action', 'subject', 'payload', 'files', 'summary', 'status', 'reason', 'reviewed_at'];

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * La fiche visée, toujours cherchée à travers son service.
     */
    public function target(): ?Model
    {
        if ($this->section === self::PRESENTATION) {
            return $this->service;
        }

        return $this->record_id ? $this->service->{$this->section}()->find($this->record_id) : null;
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
                $data = [...$this->payloadForService(), ...$this->publishFiles($target)];
                $this->action === 'create' ? $this->service->{$this->section}()->create($data) : $target->update($data);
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
     * Une unité ou un chef supprimé depuis la demande ne doit pas être rattaché.
     *
     * @return array<string, mixed>
     */
    private function payloadForService(): array
    {
        $data = $this->payload ?? [];

        if (! empty($data['unit_id']) && ! $this->service->units()->whereKey($data['unit_id'])->exists()) {
            $data['unit_id'] = null;
        }

        if (! empty($data['chief_id']) && ! $this->service->practitioners()->whereKey($data['chief_id'])->exists()) {
            $data['chief_id'] = null;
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
