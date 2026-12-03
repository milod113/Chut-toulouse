<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlugs;
use App\Http\Controllers\Admin\Concerns\ResizesImages;
use App\Http\Controllers\Controller;
use App\Models\Establishment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EstablishmentController extends Controller
{
    use GeneratesSlugs;
    use ResizesImages;

    public function index(): View
    {
        return view('admin.establishments.index', ['establishments' => Establishment::withCount('services')->orderBy('name')->paginate(20)]);
    }

    public function create(): View
    {
        return $this->form(new Establishment);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $establishment = Establishment::create([
            ...$data,
            'slug' => $this->uniqueSlug(Establishment::class, $data['name']),
            'image' => 'images/card-etablissement.svg',
        ]);
        $this->savePhotos($request, $establishment);

        return redirect()->route('admin.establishments.index')->with('status', 'Établissement : ajout enregistré.');
    }

    public function edit(Establishment $establishment): View
    {
        return $this->form($establishment);
    }

    public function update(Request $request, Establishment $establishment): RedirectResponse
    {
        $establishment->update($this->validated($request));
        $this->savePhotos($request, $establishment);

        return redirect()->route('admin.establishments.index')->with('status', 'Établissement : modification enregistrée.');
    }

    public function destroy(Establishment $establishment): RedirectResponse
    {
        $establishment->deleteWithFiles();

        return redirect()->route('admin.establishments.index')->with('status', 'Établissement : suppression effectuée.');
    }

    private function form(Establishment $establishment): View
    {
        return view('admin.establishments.form', ['establishment' => $establishment->loadMissing('photos')]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'banner' => ['nullable', ...self::IMAGE_RULES],
            'photos' => ['nullable', 'array', 'max:20'],
            'photos.*' => self::IMAGE_RULES,
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['integer'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'address_ar' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:5000'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ], attributes: ['banner' => 'Photo de bannière', 'photos' => 'Photos', 'photos.*' => 'Photo']);

        return Arr::except($data, ['banner', 'photos', 'remove_photos']);
    }

    /**
     * Bannière et galerie : les photos sont réduites et débarrassées de leurs métadonnées.
     */
    private function savePhotos(Request $request, Establishment $establishment): void
    {
        if ($request->hasFile('banner')) {
            Storage::disk('public')->delete(array_filter([$establishment->banner]));
            $establishment->update(['banner' => $this->resizeImage($request->file('banner'), 2000)->store('establishments', 'public')]);
        } elseif ($request->boolean('remove_banner') && $establishment->banner) {
            Storage::disk('public')->delete($establishment->banner);
            $establishment->update(['banner' => null]);
        }

        $establishment->photos()->whereIn('id', (array) $request->input('remove_photos', []))->get()->each->delete();

        foreach ($request->file('photos', []) as $file) {
            $establishment->photos()->create([
                'album' => $establishment->name,
                'image' => $this->resizeImage($file)->store('photos', 'public'),
            ]);
        }
    }
}
