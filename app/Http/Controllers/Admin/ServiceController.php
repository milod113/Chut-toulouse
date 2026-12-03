<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlugs;
use App\Http\Controllers\Controller;
use App\Models\Establishment;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use GeneratesSlugs;

    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::with('establishment')->orderBy('name')->paginate(20)]);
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

    public function edit(Service $service): View
    {
        return $this->form($service);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request));

        return redirect()->route('admin.services.index')->with('status', 'Service : modification enregistrée.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('status', 'Service : suppression effectuée.');
    }

    private function form(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'establishments' => Establishment::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name_ar' => ['nullable', 'string', 'max:255'],
            'category_ar' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:5000'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'phone' => ['nullable', 'string', 'max:255'],
            'establishment_id' => ['nullable', 'exists:establishments,id'],
        ]);
    }
}
