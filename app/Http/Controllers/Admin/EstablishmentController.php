<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlugs;
use App\Http\Controllers\Controller;
use App\Models\Establishment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EstablishmentController extends Controller
{
    use GeneratesSlugs;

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

        Establishment::create([
            ...$data,
            'slug' => $this->uniqueSlug(Establishment::class, $data['name']),
            'image' => 'images/card-etablissement.svg',
        ]);

        return redirect()->route('admin.establishments.index')->with('status', 'Établissement : ajout enregistré.');
    }

    public function edit(Establishment $establishment): View
    {
        return $this->form($establishment);
    }

    public function update(Request $request, Establishment $establishment): RedirectResponse
    {
        $establishment->update($this->validated($request));

        return redirect()->route('admin.establishments.index')->with('status', 'Établissement : modification enregistrée.');
    }

    public function destroy(Establishment $establishment): RedirectResponse
    {
        $establishment->delete();

        return redirect()->route('admin.establishments.index')->with('status', 'Établissement : suppression effectuée.');
    }

    private function form(Establishment $establishment): View
    {
        return view('admin.establishments.form', ['establishment' => $establishment]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name_ar' => ['nullable', 'string', 'max:255'],
            'address_ar' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:5000'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
