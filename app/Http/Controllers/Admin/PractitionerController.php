<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Practitioner;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PractitionerController extends Controller
{
    public function index(): View
    {
        return view('admin.practitioners.index', ['practitioners' => Practitioner::with('service')->orderBy('last_name')->paginate(20)]);
    }

    public function create(): View
    {
        return $this->form(new Practitioner);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Practitioner::create($data);

        return redirect()->route('admin.practitioners.index')->with('status', 'Professionnel : ajout enregistré.');
    }

    public function edit(Practitioner $practitioner): View
    {
        return $this->form($practitioner);
    }

    public function update(Request $request, Practitioner $practitioner): RedirectResponse
    {
        $practitioner->update($this->validated($request));

        return redirect()->route('admin.practitioners.index')->with('status', 'Professionnel : modification enregistrée.');
    }

    public function destroy(Practitioner $practitioner): RedirectResponse
    {
        $practitioner->delete();

        return redirect()->route('admin.practitioners.index')->with('status', 'Professionnel : suppression effectuée.');
    }

    private function form(Practitioner $practitioner): View
    {
        return view('admin.practitioners.form', [
            'practitioner' => $practitioner,
            'services' => Service::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Practitioner::CATEGORIES))],
            'role' => ['nullable', 'string', 'max:255'],
            'role_ar' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:20'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'specialty' => ['nullable', 'string', 'max:255'],
            'service_id' => ['nullable', 'exists:services,id'],
        ]);

        return [...$data, 'is_visible' => $request->boolean('is_visible')];
    }
}
