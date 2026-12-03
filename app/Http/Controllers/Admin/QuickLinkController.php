<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ChoosesLinks;
use App\Http\Controllers\Controller;
use App\Models\QuickLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuickLinkController extends Controller
{
    use ChoosesLinks;

    public function index(): RedirectResponse
    {
        return redirect()->route('admin.cards.index');
    }

    public function create(): View
    {
        return $this->form(new QuickLink(['icon' => 'arrow', 'sort_order' => QuickLink::max('sort_order') + 1]));
    }

    public function store(Request $request): RedirectResponse
    {
        QuickLink::create($this->validated($request));

        return redirect()->route('admin.cards.index')->with('status', 'Raccourci : ajout enregistré.');
    }

    public function edit(QuickLink $quickLink): View
    {
        return $this->form($quickLink);
    }

    public function update(Request $request, QuickLink $quickLink): RedirectResponse
    {
        $quickLink->update($this->validated($request));

        return redirect()->route('admin.cards.index')->with('status', 'Raccourci : modification enregistrée.');
    }

    public function destroy(QuickLink $quickLink): RedirectResponse
    {
        $quickLink->delete();

        return redirect()->route('admin.cards.index')->with('status', 'Raccourci : suppression effectuée.');
    }

    private function form(QuickLink $quickLink): View
    {
        return view('admin.cards.quick-link', ['quickLink' => $quickLink, 'destinations' => $this->destinations()]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'label_ar' => ['nullable', 'string', 'max:60'],
            ...$this->linkRules(),
            'icon' => ['required', Rule::in(array_keys(QuickLink::ICONS))],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], $this->linkMessages(), ['label' => 'Libellé', 'icon' => 'Icône', 'sort_order' => 'Position']);

        return $this->withChosenUrl($data);
    }
}
