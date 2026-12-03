<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoreValue;
use App\Models\QuickLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoreValueController extends Controller
{
    public function index(): View
    {
        return view('admin.values.index', ['values' => CoreValue::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.values.form', ['value' => new CoreValue(['icon' => 'heart', 'is_visible' => true, 'sort_order' => CoreValue::max('sort_order') + 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        CoreValue::create($this->validated($request));

        return redirect()->route('admin.core-values.index')->with('status', 'Valeur : ajout enregistré.');
    }

    public function edit(CoreValue $coreValue): View
    {
        return view('admin.values.form', ['value' => $coreValue]);
    }

    public function update(Request $request, CoreValue $coreValue): RedirectResponse
    {
        $coreValue->update($this->validated($request));

        return redirect()->route('admin.core-values.index')->with('status', 'Valeur : modification enregistrée.');
    }

    public function destroy(CoreValue $coreValue): RedirectResponse
    {
        $coreValue->delete();

        return redirect()->route('admin.core-values.index')->with('status', 'Valeur : suppression effectuée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'name_ar' => ['nullable', 'string', 'max:80'],
            'behaviours' => ['required', 'string', 'max:2000'],
            'behaviours_ar' => ['nullable', 'string', 'max:2000'],
            'icon' => ['required', Rule::in(array_keys(QuickLink::ICONS))],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], attributes: ['name' => 'Nom de la valeur', 'behaviours' => 'Gestes concrets', 'icon' => 'Icône', 'sort_order' => 'Position']);

        return [...$data, 'is_visible' => $request->boolean('is_visible')];
    }
}
