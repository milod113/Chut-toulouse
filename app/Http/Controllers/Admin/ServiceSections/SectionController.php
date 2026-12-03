<?php

namespace App\Http\Controllers\Admin\ServiceSections;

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
    /** Nom de la relation sur le service, repris dans les adresses. */
    protected string $section;

    protected string $label;

    /**
     * @return array<string, array{label: string, rules: array<mixed>, type?: string, options?: array<mixed>, rtl?: bool}>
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
        $service->{$this->section}()->create($this->validated($request, $service));

        return $this->backToList($service, 'ajout enregistré.');
    }

    public function edit(Service $service, string $record): View
    {
        return $this->form($service, $service->{$this->section}()->findOrFail($record));
    }

    public function update(Request $request, Service $service, string $record): RedirectResponse
    {
        $model = $service->{$this->section}()->findOrFail($record);
        $model->update($this->validated($request, $service, $model));

        return $this->backToList($service, 'modification enregistrée.');
    }

    public function destroy(Service $service, string $record): RedirectResponse
    {
        $service->{$this->section}()->findOrFail($record)->delete();

        return $this->backToList($service, 'suppression effectuée.');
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
     * @return array<string, mixed>
     */
    private function validated(Request $request, Service $service, ?Model $record = null): array
    {
        $fields = $this->fields($service);
        $data = $request->validate(
            array_map(fn (array $field): array => $field['rules'], $fields),
            attributes: array_map(fn (array $field): string => $field['label'], $fields),
        );

        foreach ($fields as $name => $field) {
            $type = $field['type'] ?? 'text';

            if ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
            }

            if ($type !== 'file') {
                continue;
            }

            $file = $data[$name] ?? null;
            unset($data[$name]);

            if ($file instanceof UploadedFile) {
                if ($record?->getAttribute($name)) {
                    Storage::disk('public')->delete($record->getAttribute($name));
                }

                $data[$name] = $file->store($this->section, 'public');
            }
        }

        return $data;
    }

    private function backToList(Service $service, string $message): RedirectResponse
    {
        return redirect()->route("admin.services.{$this->section}.index", $service)->with('status', "{$this->label} : {$message}");
    }
}
