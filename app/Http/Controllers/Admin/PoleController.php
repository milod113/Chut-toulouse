<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlugs;
use App\Http\Controllers\Controller;
use App\Models\Pole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PoleController extends Controller
{
    use GeneratesSlugs;

    public function index(): View
    {
        return view('admin.poles.index', ['poles' => Pole::withCount('services')->orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.poles.form', ['pole' => new Pole(['sort_order' => Pole::max('sort_order') + 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, new Pole);

        Pole::create([...$data, 'slug' => $this->uniqueSlug(Pole::class, $data['name'])]);

        return redirect()->route('admin.poles.index')->with('status', 'Pôle : ajout enregistré.');
    }

    public function edit(Pole $pole): View
    {
        return view('admin.poles.form', ['pole' => $pole->load('services')]);
    }

    public function update(Request $request, Pole $pole): RedirectResponse
    {
        $pole->update($this->validated($request, $pole));

        return redirect()->route('admin.poles.index')->with('status', 'Pôle : modification enregistrée.');
    }

    /**
     * Un pôle qui contient encore des services ne peut pas être supprimé.
     */
    public function destroy(Pole $pole): RedirectResponse
    {
        if ($pole->services()->exists()) {
            return redirect()->route('admin.poles.index')->with('status', "Pôle : « {$pole->name} » contient encore des services. Rattachez-les à un autre pôle avant de le supprimer.");
        }

        $pole->delete();

        return redirect()->route('admin.poles.index')->with('status', 'Pôle : suppression effectuée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, Pole $pole): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('poles')->ignore($pole)],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], attributes: ['name' => 'Nom', 'sort_order' => 'Position']);
    }
}
