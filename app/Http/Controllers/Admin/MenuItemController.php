<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ChoosesLinks;
use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    use ChoosesLinks;

    public function index(): View
    {
        return view('admin.menu.index', [
            'sections' => MenuItem::roots(MenuItem::MAIN)->with('children.children')->get(),
            'topLinks' => MenuItem::roots(MenuItem::TOP)->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $location = $request->query('location') === MenuItem::TOP ? MenuItem::TOP : MenuItem::MAIN;
        $parent = $this->parentFor($location, $request->integer('parent'));
        $item = new MenuItem([
            'location' => $location,
            'parent_id' => $parent?->id,
            'sort_order' => MenuItem::where('location', $location)->where('parent_id', $parent?->id)->max('sort_order') + 1,
        ]);

        return $this->form($item, MenuItem::kind($location, $parent));
    }

    public function store(Request $request): RedirectResponse
    {
        $location = $request->input('location') === MenuItem::TOP ? MenuItem::TOP : MenuItem::MAIN;
        $parent = $this->parentFor($location, $request->integer('parent_id'));

        MenuItem::create([
            ...$this->validated($request, MenuItem::kind($location, $parent)),
            'location' => $location,
            'parent_id' => $parent?->id,
        ]);

        return redirect()->route('admin.menu-items.index')->with('status', 'Menu : ajout enregistré.');
    }

    public function edit(MenuItem $menuItem): View
    {
        return $this->form($menuItem, MenuItem::kind($menuItem->location, $menuItem->parent));
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $kind = MenuItem::kind($menuItem->location, $menuItem->parent);
        $data = $this->validated($request, $kind);

        if ($menuItem->parent_id !== null) {
            // Un élément ne se déplace que vers un parent de même niveau.
            $data['parent_id'] = $request->validate(['parent_id' => ['required', Rule::in(array_keys($this->parents($kind)))]])['parent_id'];
        }

        $menuItem->update($data);

        return redirect()->route('admin.menu-items.index')->with('status', 'Menu : modification enregistrée.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')->with('status', 'Menu : suppression effectuée.');
    }

    /**
     * Le parent demandé, s’il peut recevoir un élément à cet emplacement.
     */
    private function parentFor(string $location, int $id): ?MenuItem
    {
        if ($id === 0) {
            return null;
        }

        abort_if($location === MenuItem::TOP, 404);

        $parent = MenuItem::where('location', MenuItem::MAIN)->findOrFail($id);

        // Une rubrique ou une colonne peut avoir des enfants, pas un lien.
        abort_if($parent->parent !== null && $parent->parent->parent_id !== null, 404);

        return $parent;
    }

    /**
     * @return array<int, string>
     */
    private function parents(string $kind): array
    {
        $sections = MenuItem::roots(MenuItem::MAIN)->with('children')->get();

        if ($kind === 'column') {
            return $sections->pluck('label', 'id')->all();
        }

        $columns = [];

        foreach ($sections as $section) {
            foreach ($section->children as $column) {
                $columns[$column->id] = "{$section->label} › {$column->label}";
            }
        }

        return $columns;
    }

    private function form(MenuItem $item, string $kind): View
    {
        return view('admin.menu.form', [
            'item' => $item,
            'kind' => $kind,
            'parents' => $item->exists && $item->parent_id !== null ? $this->parents($kind) : [],
            'destinations' => $kind === 'link' ? $this->destinations() : [],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, string $kind): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'label_ar' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            ...($kind === 'link' ? $this->linkRules() : []),
        ], $this->linkMessages(), ['label' => 'Libellé', 'sort_order' => 'Position']);

        return $kind === 'link' ? $this->withChosenUrl($data) : $data;
    }
}
