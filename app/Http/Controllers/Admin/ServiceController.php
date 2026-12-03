<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlugs;
use App\Http\Controllers\Admin\Concerns\RequestsApproval;
use App\Http\Controllers\Admin\Concerns\ResizesImages;
use App\Http\Controllers\Controller;
use App\Models\ChangeRequest;
use App\Models\Establishment;
use App\Models\Pole;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use GeneratesSlugs;
    use RequestsApproval;
    use ResizesImages;

    private const CHIEF_LABELS = [
        'description' => 'Description', 'description_ar' => 'Description (arabe)',
        'missions' => 'Missions', 'missions_ar' => 'Missions (arabe)',
        'phone' => 'Téléphone', 'email' => 'Adresse e-mail',
        'location' => 'Localisation', 'location_ar' => 'Localisation (arabe)',
        'consultation_hours' => 'Horaires de consultation', 'consultation_hours_ar' => 'Horaires (arabe)',
        'beds' => 'Nombre de lits',
        'banner' => 'Photo de bannière',
    ];

    /** Champs réservés à l’administrateur : un chef de service ne peut pas les changer. */
    private const ADMIN_ONLY = ['name', 'name_ar', 'pole_id', 'establishment_id', 'chief_id'];

    public function index(Request $request): View
    {
        $pole = $request->integer('pole');

        return view('admin.services.index', [
            'services' => Service::with('establishment', 'pole')->when($pole, fn ($query) => $query->where('pole_id', $pole))->orderBy('name')->paginate(20)->withQueryString(),
            'poles' => Pole::orderBy('sort_order')->orderBy('name')->pluck('name', 'id'),
            'pole' => $pole,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Service);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Service::create([...$data, 'slug' => $this->uniqueSlug(Service::class, $data['name'])]);

        return redirect()->route('admin.services.index')->with('status', 'Service : ajout enregistré.');
    }

    public function edit(Request $request, Service $service): View
    {
        return $this->form($this->withPendingValues($request, $service, ChangeRequest::PRESENTATION, $service));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validated($request, $service);
        $uploads = $request->hasFile('banner') ? ['banner' => $this->resizeImage($request->file('banner'), 2000)] : [];

        if ($request->user()->can('admin')) {
            if ($uploads !== []) {
                Storage::disk('public')->delete(array_filter([$service->banner]));
                $data['banner'] = $uploads['banner']->store('service', 'public');
            }

            if ($request->boolean('remove_banner') && $uploads === []) {
                Storage::disk('public')->delete(array_filter([$service->banner]));
                $data['banner'] = null;
            }

            $service->update($data);
            $message = 'Service : modification enregistrée.';
        } else {
            $fields = array_map(fn (string $label): array => ['label' => $label], self::CHIEF_LABELS);
            $message = $this->submitForApproval($request, $service, ChangeRequest::PRESENTATION, $service, $data, $uploads, $fields)
                ? 'Présentation : demande envoyée à l’administrateur. Elle sera publiée après validation.'
                : 'Présentation : aucune modification à envoyer.';
        }

        return redirect()->route('admin.services.edit', $service)->with('status', $message);
    }

    public function destroy(Service $service): RedirectResponse
    {
        // Supprimées une à une pour effacer aussi leurs fichiers.
        $service->publications->each->delete();
        $service->guides->each->delete();
        ChangeRequest::where('service_id', $service->id)->get()->each->delete();
        $service->deleteWithFiles();

        return redirect()->route('admin.services.index')->with('status', 'Service : suppression effectuée.');
    }

    private function form(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'establishments' => Establishment::orderBy('name')->pluck('name', 'id'),
            'poles' => Pole::orderBy('sort_order')->orderBy('name')->pluck('name', 'id'),
            'staff' => $service->exists ? $service->practitioners()->orderBy('last_name')->get()->pluck('full_name', 'id') : [],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Service $service = null): array
    {
        $rules = [
            'banner' => ['nullable', ...self::IMAGE_RULES],
            'chief_id' => ['nullable', Rule::exists('practitioners', 'id')->where('service_id', $service?->id ?? 0)],
            'missions' => ['nullable', 'string', 'max:5000'],
            'missions_ar' => ['nullable', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'location_ar' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'consultation_hours' => ['nullable', 'string', 'max:255'],
            'consultation_hours_ar' => ['nullable', 'string', 'max:255'],
            'beds' => ['nullable', 'integer', 'min:0', 'max:2000'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:5000'],
            'name' => ['required', 'string', 'max:255'],
            'pole_id' => ['nullable', 'exists:poles,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'phone' => ['nullable', 'string', 'max:255'],
            'establishment_id' => ['nullable', 'exists:establishments,id'],
        ];

        if ($request->user()->cannot('admin')) {
            $rules = Arr::except($rules, self::ADMIN_ONLY);
        }

        $data = $request->validate($rules);
        unset($data['banner']);

        return $data;
    }
}
