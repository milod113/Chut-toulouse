<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\RequestsApproval;
use App\Http\Controllers\Controller;
use App\Models\Direction;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Liste, ajout, modification et suppression d’une rubrique rattachée à un service ou à une direction.
 * Chaque fiche est toujours cherchée à travers son propriétaire.
 *
 * Les classes filles déclarent fields($owner) : les champs, leurs libellés et leurs règles.
 */
abstract class OwnerSectionController extends Controller
{
    use RequestsApproval;

    protected const SENT = 'demande envoyée à l’administrateur. Elle sera publiée après validation.';

    /** Nom de la relation sur le propriétaire, repris dans les adresses. */
    protected string $section;

    protected string $label;

    /** « services » ou « directions » : préfixe des routes d’administration. */
    protected string $area;

    /**
     * @return array<string, callable(Model): mixed>
     */
    abstract protected function columns(): array;

    protected function listing(Service|Direction $owner): View
    {
        return view('admin.sections.index', [
            ...$this->shared($owner),
            'columns' => $this->columns(),
            'records' => $owner->{$this->section}()->get(),
        ]);
    }

    protected function blank(Service|Direction $owner): View
    {
        return $this->form($owner, $owner->{$this->section}()->make());
    }

    protected function add(Request $request, Service|Direction $owner): RedirectResponse
    {
        [$data, $uploads] = $this->validated($request, $owner);

        return $this->createRecord($request, $owner, $data, $uploads)
            ? $this->backToList($owner, 'ajout enregistré.')
            : $this->backToList($owner, self::SENT);
    }

    protected function editRecord(Request $request, Service|Direction $owner, string $record): View
    {
        $model = $owner->{$this->section}()->findOrFail($record);

        return $this->form($owner, $this->withPendingValues($request, $owner, $this->section, $model));
    }

    protected function change(Request $request, Service|Direction $owner, string $record): RedirectResponse
    {
        $model = $owner->{$this->section}()->findOrFail($record);
        [$data, $uploads] = $this->validated($request, $owner);

        if ($request->user()->can('admin')) {
            $model->update([...$data, ...$this->storeUploads($uploads, $model)]);

            return $this->backToList($owner, 'modification enregistrée.');
        }

        // Retirer une personne du site (retrait de son accord) prend effet tout de suite.
        if (($data['is_visible'] ?? null) === false && $model->getAttribute('is_visible')) {
            $model->update(['is_visible' => false]);
        }

        $sent = $this->submitForApproval($request, $owner, $this->section, $model, $data, $uploads, $this->fields($owner));

        return $this->backToList($owner, $sent ? self::SENT : 'aucune modification à envoyer.');
    }

    protected function remove(Request $request, Service|Direction $owner, string $record): RedirectResponse
    {
        $model = $owner->{$this->section}()->findOrFail($record);

        if ($request->user()->can('admin')) {
            $model->delete();

            return $this->backToList($owner, 'suppression effectuée.');
        }

        $this->requestDeletion($request, $owner, $this->section, $model);

        return $this->backToList($owner, self::SENT);
    }

    /**
     * Enregistre directement pour un administrateur (true), sinon envoie une demande (false).
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, UploadedFile>  $uploads
     */
    protected function createRecord(Request $request, Service|Direction $owner, array $data, array $uploads): bool
    {
        if ($request->user()->can('admin')) {
            $owner->{$this->section}()->create([...$data, ...$this->storeUploads($uploads)]);

            return true;
        }

        $this->submitForApproval($request, $owner, $this->section, null, $data, $uploads, $this->fields($owner));

        return false;
    }

    protected function backToList(Service|Direction $owner, string $message): RedirectResponse
    {
        return redirect()->route("admin.{$this->area}.{$this->section}.index", $owner)->with('status', "{$this->label} : {$message}");
    }

    /**
     * Une liste de choix limitée aux éléments du propriétaire.
     *
     * @param  array<int|string, string>  $options
     * @return array{label: string, rules: array<mixed>, type: string, options: array<int|string, string>}
     */
    protected function select(string $label, array $options, bool $required = false): array
    {
        return ['label' => $label, 'type' => 'select', 'options' => $options, 'rules' => [$required ? 'required' : 'nullable', Rule::in(array_keys($options))]];
    }

    /**
     * @return array<string, mixed>
     */
    private function shared(Service|Direction $owner): array
    {
        return ['owner' => $owner, 'area' => $this->area, 'section' => $this->section, 'label' => $this->label];
    }

    private function form(Service|Direction $owner, Model $record): View
    {
        return view('admin.sections.form', [...$this->shared($owner), 'fields' => $this->fields($owner), 'record' => $record]);
    }

    /**
     * @return array{array<string, mixed>, array<string, UploadedFile>} les valeurs saisies et les fichiers envoyés
     */
    protected function validated(Request $request, Service|Direction $owner): array
    {
        $fields = $this->fields($owner);
        $data = $request->validate(
            array_map(fn (array $field): array => $field['rules'], $fields),
            attributes: array_map(fn (array $field): string => $field['label'], $fields),
        );
        $uploads = [];

        foreach ($fields as $name => $field) {
            $type = $field['type'] ?? 'text';

            if ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
            }

            if ($type !== 'file') {
                continue;
            }

            if (($data[$name] ?? null) instanceof UploadedFile) {
                $uploads[$name] = $this->prepareUpload($data[$name]);
            }

            unset($data[$name]);
        }

        return [$data, $uploads];
    }

    protected function prepareUpload(UploadedFile $file): UploadedFile
    {
        return $file;
    }

    /**
     * @param  array<string, UploadedFile>  $uploads
     * @return array<string, string>
     */
    private function storeUploads(array $uploads, ?Model $record = null): array
    {
        $paths = [];

        foreach ($uploads as $name => $file) {
            if ($record?->getAttribute($name)) {
                Storage::disk('public')->delete($record->getAttribute($name));
            }

            $paths[$name] = $file->store($this->section, 'public');
        }

        return $paths;
    }
}
