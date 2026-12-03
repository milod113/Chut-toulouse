<?php

namespace App\Http\Controllers\Admin\ServiceSections;

use App\Http\Controllers\Admin\Concerns\RequestsApproval;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Liste, ajout, modification et suppression d’une rubrique rattachée à un service.
 * Chaque fiche est toujours cherchée à travers son service.
 */
abstract class SectionController extends Controller
{
    use RequestsApproval;

    private const SENT = 'demande envoyée à l’administrateur. Elle sera publiée après validation.';

    /** Nom de la relation sur le service, repris dans les adresses. */
    protected string $section;

    protected string $label;

    /**
     * @return array<string, array{label: string, rules: array<mixed>, type?: string, options?: array<mixed>, rtl?: bool, suggestions?: list<string>}>
     */
    abstract protected function fields(Service $service): array;

    /**
     * @return array<string, callable(Model): mixed>
     */
    abstract protected function columns(): array;

    public function index(Service $service): View
    {
        return view('admin.services.sections.index', [
            'service' => $service,
            'section' => $this->section,
            'label' => $this->label,
            'columns' => $this->columns(),
            'records' => $service->{$this->section}()->get(),
        ]);
    }

    public function create(Service $service): View
    {
        return $this->form($service, $service->{$this->section}()->make());
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        [$data, $uploads] = $this->validated($request, $service);

        if ($request->user()->can('admin')) {
            $service->{$this->section}()->create([...$data, ...$this->storeUploads($uploads)]);

            return $this->backToList($service, 'ajout enregistré.');
        }

        $this->submitForApproval($request, $service, $this->section, null, $data, $uploads, $this->fields($service));

        return $this->backToList($service, self::SENT);
    }

    public function edit(Request $request, Service $service, string $record): View
    {
        $model = $service->{$this->section}()->findOrFail($record);

        return $this->form($service, $this->withPendingValues($request, $service, $this->section, $model));
    }

    public function update(Request $request, Service $service, string $record): RedirectResponse
    {
        $model = $service->{$this->section}()->findOrFail($record);
        [$data, $uploads] = $this->validated($request, $service);

        if ($request->user()->can('admin')) {
            $model->update([...$data, ...$this->storeUploads($uploads, $model)]);

            return $this->backToList($service, 'modification enregistrée.');
        }

        // Retirer une personne du site (retrait de son accord) prend effet tout de suite.
        if (($data['is_visible'] ?? null) === false && $model->getAttribute('is_visible')) {
            $model->update(['is_visible' => false]);
        }

        $sent = $this->submitForApproval($request, $service, $this->section, $model, $data, $uploads, $this->fields($service));

        return $this->backToList($service, $sent ? self::SENT : 'aucune modification à envoyer.');
    }

    public function destroy(Request $request, Service $service, string $record): RedirectResponse
    {
        $model = $service->{$this->section}()->findOrFail($record);

        if ($request->user()->can('admin')) {
            $model->delete();

            return $this->backToList($service, 'suppression effectuée.');
        }

        $this->requestDeletion($request, $service, $this->section, $model);

        return $this->backToList($service, self::SENT);
    }

    /**
     * @return array<int, string>
     */
    protected function unitOptions(Service $service): array
    {
        return $service->units()->pluck('name', 'id')->all();
    }

    /**
     * @return array<int, string>
     */
    protected function staffOptions(Service $service): array
    {
        return $service->practitioners()->orderBy('last_name')->get()->pluck('full_name', 'id')->all();
    }

    /**
     * Une liste de choix limitée aux éléments de ce service.
     *
     * @param  array<int|string, string>  $options
     * @return array{label: string, rules: array<mixed>, type: string, options: array<int|string, string>}
     */
    protected function select(string $label, array $options, bool $required = false): array
    {
        return ['label' => $label, 'type' => 'select', 'options' => $options, 'rules' => [$required ? 'required' : 'nullable', Rule::in(array_keys($options))]];
    }

    private function form(Service $service, Model $record): View
    {
        return view('admin.services.sections.form', [
            'service' => $service,
            'section' => $this->section,
            'label' => $this->label,
            'fields' => $this->fields($service),
            'record' => $record,
        ]);
    }

    /**
     * @return array{array<string, mixed>, array<string, UploadedFile>} les valeurs saisies et les fichiers envoyés
     */
    private function validated(Request $request, Service $service): array
    {
        $fields = $this->fields($service);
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
                $uploads[$name] = $data[$name];
            }

            unset($data[$name]);
        }

        return [$data, $uploads];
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

    private function backToList(Service $service, string $message): RedirectResponse
    {
        return redirect()->route("admin.services.{$this->section}.index", $service)->with('status', "{$this->label} : {$message}");
    }
}
