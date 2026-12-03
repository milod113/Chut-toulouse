<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\ChangeRequest;
use App\Models\Direction;
use App\Models\Service;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Transforme la saisie d’un chef de service en demande à valider.
 */
trait RequestsApproval
{
    /**
     * Pour une modification, seuls les champs réellement changés sont retenus : l’approbation
     * n’écrase donc pas ce que l’administrateur a corrigé ailleurs sur la fiche.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, UploadedFile>  $uploads
     * @param  array<string, array{label: string, options?: array<mixed>}>  $fields
     */
    private function submitForApproval(Request $request, Service|Direction $owner, string $section, ?Model $record, array $data, array $uploads, array $fields): bool
    {
        $isNew = $record === null;
        $normalize = fn (mixed $value): string => str_replace("\r\n", "\n", (string) match (true) {
            is_bool($value) => (int) $value,
            $value instanceof DateTimeInterface => $value->format('Y-m-d'),
            default => $value,
        });

        $payload = $isNew ? $data : array_filter($data, fn (mixed $value, string $field): bool => $normalize($value) !== $normalize($record->getAttribute($field)), ARRAY_FILTER_USE_BOTH);

        $pending = $isNew ? null : ChangeRequest::pending()->where([$owner->getForeignKey() => $owner->getKey(), 'section' => $section, 'record_id' => $record->getKey()])->first();
        $files = $pending?->action === 'update' ? ($pending->files ?? []) : [];

        foreach ($uploads as $field => $file) {
            if (isset($files[$field])) {
                Storage::disk('local')->delete($files[$field]);
            }

            $files[$field] = $file->store('pending', 'local');
        }

        if ($payload === [] && $files === []) {
            // Le chef est revenu à la version en ligne : plus rien à valider.
            $pending?->delete();

            return false;
        }

        $show = function (string $field, mixed $value) use ($fields): string {
            if (isset($fields[$field]['options'])) {
                return (string) ($fields[$field]['options'][$value] ?? '');
            }

            return match (true) {
                is_bool($value) => $value ? 'Oui' : 'Non',
                $value instanceof DateTimeInterface => $value->format('d/m/Y'),
                default => (string) $value,
            };
        };

        $summary = [];

        foreach ($payload as $field => $value) {
            if ($isNew && ($value === null || $value === '')) {
                continue;
            }

            $summary[] = [
                'label' => $fields[$field]['label'] ?? $field,
                'before' => $isNew ? null : $show($field, $record->getAttribute($field)),
                'after' => $show($field, $value),
            ];
        }

        $attributes = [
            $owner->getForeignKey() => $owner->getKey(),
            'user_id' => $request->user()->id,
            'section' => $section,
            'record_id' => $record?->getKey(),
            'action' => $isNew ? 'create' : 'update',
            'subject' => $this->subjectOf($record, $data, $owner, $section),
            'payload' => $payload,
            'files' => $files,
            'summary' => $summary,
        ];

        $pending ? $pending->update($attributes) : ChangeRequest::create($attributes);

        return true;
    }

    private function requestDeletion(Request $request, Service|Direction $owner, string $section, Model $record): void
    {
        // Une suppression remplace toute modification encore en attente sur la même fiche.
        ChangeRequest::pending()->where([$owner->getForeignKey() => $owner->getKey(), 'section' => $section, 'record_id' => $record->getKey()])->get()->each->delete();

        ChangeRequest::create([
            $owner->getForeignKey() => $owner->getKey(),
            'user_id' => $request->user()->id,
            'section' => $section,
            'record_id' => $record->getKey(),
            'action' => 'delete',
            'subject' => $this->subjectOf($record, [], $owner, $section),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function subjectOf(?Model $record, array $data, Service|Direction $owner, string $section): string
    {
        if ($section === ChangeRequest::PRESENTATION) {
            return $owner->name;
        }

        $source = [...($record?->getAttributes() ?? []), ...$data];

        return (string) ($source['name'] ?? $source['title'] ?? trim(($source['first_name'] ?? '').' '.($source['last_name'] ?? '')));
    }

    /**
     * Les valeurs en attente, pour que le formulaire reprenne la dernière saisie du chef.
     */
    private function withPendingValues(Request $request, Service|Direction $owner, string $section, Model $record): Model
    {
        if ($record->exists && $request->user()->cannot('admin')) {
            $pending = ChangeRequest::pending()->where([$owner->getForeignKey() => $owner->getKey(), 'section' => $section, 'record_id' => $record->getKey(), 'action' => 'update'])->first();
            $record->fill($pending?->payload ?? []);
        }

        return $record;
    }
}
