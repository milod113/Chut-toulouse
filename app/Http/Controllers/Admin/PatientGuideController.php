<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\DefinesGuideFields;
use App\Http\Controllers\Controller;
use App\Models\PatientGuide;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Tous les guides, y compris ceux qui concernent tout l’hôpital.
 */
class PatientGuideController extends Controller
{
    use DefinesGuideFields;

    public function index(): View
    {
        return view('admin.guides.index', ['guides' => PatientGuide::with('service')->orderBy('title')->paginate(20)]);
    }

    public function create(): View
    {
        return $this->form(new PatientGuide);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->requireOnePdf($request);
        PatientGuide::create($this->data($request, new PatientGuide));

        return redirect()->route('admin.guides.index')->with('status', 'Guide : ajout enregistré.');
    }

    public function edit(PatientGuide $guide): View
    {
        return $this->form($guide);
    }

    public function update(Request $request, PatientGuide $guide): RedirectResponse
    {
        $guide->update($this->data($request, $guide));

        return redirect()->route('admin.guides.index')->with('status', 'Guide : modification enregistrée.');
    }

    public function destroy(PatientGuide $guide): RedirectResponse
    {
        $guide->delete();

        return redirect()->route('admin.guides.index')->with('status', 'Guide : suppression effectuée.');
    }

    private function form(PatientGuide $guide): View
    {
        return view('admin.guides.form', [
            'guide' => $guide,
            'services' => Service::orderBy('name')->pluck('name', 'id'),
            'types' => array_combine(PatientGuide::TYPES, PatientGuide::TYPES),
        ]);
    }

    /**
     * Les champs validés ; un nouveau fichier remplace l’ancien.
     *
     * @return array<string, mixed>
     */
    private function data(Request $request, PatientGuide $guide): array
    {
        $fields = $this->guideFields();
        $data = $request->validate(
            ['service_id' => ['nullable', 'exists:services,id'], ...array_map(fn (array $field): array => $field['rules'], $fields)],
            attributes: array_map(fn (array $field): string => $field['label'], $fields),
        );

        foreach (['file', 'file_ar'] as $name) {
            unset($data[$name]);

            if ($request->hasFile($name)) {
                Storage::disk('public')->delete(array_filter([$guide->$name]));
                $data[$name] = $request->file($name)->store('guides', 'public');
            }
        }

        return $data;
    }
}
