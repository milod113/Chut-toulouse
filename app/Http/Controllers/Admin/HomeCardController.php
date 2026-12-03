<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ChoosesLinks;
use App\Http\Controllers\Admin\Concerns\ResizesImages;
use App\Http\Controllers\Controller;
use App\Models\HomeCard;
use App\Models\QuickLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeCardController extends Controller
{
    use ChoosesLinks, ResizesImages;

    /**
     * Les cartes et les liens « En 1 clic » : tout ce qui compose l’accueil.
     */
    public function index(): View
    {
        return view('admin.cards.index', [
            'cards' => HomeCard::orderBy('sort_order')->orderBy('id')->get(),
            'quickLinks' => QuickLink::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new HomeCard(['is_active' => true, 'color' => 'primary', 'sort_order' => HomeCard::max('sort_order') + 1]));
    }

    public function store(Request $request): RedirectResponse
    {
        HomeCard::create($this->validated($request, new HomeCard));

        return redirect()->route('admin.cards.index')->with('status', 'Carte : ajout enregistré.');
    }

    public function edit(HomeCard $card): View
    {
        return $this->form($card);
    }

    public function update(Request $request, HomeCard $card): RedirectResponse
    {
        $previous = $card->image;
        $card->update($this->validated($request, $card));

        if ($card->image !== $previous) {
            HomeCard::deleteUpload($previous);
        }

        return redirect()->route('admin.cards.index')->with('status', 'Carte : modification enregistrée.');
    }

    public function destroy(HomeCard $card): RedirectResponse
    {
        $card->delete();

        return redirect()->route('admin.cards.index')->with('status', 'Carte : suppression effectuée.');
    }

    private function form(HomeCard $card): View
    {
        return view('admin.cards.form', ['card' => $card, 'destinations' => $this->destinations()]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, HomeCard $card): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'title_ar' => ['nullable', 'string', 'max:80'],
            ...$this->linkRules(),
            'photo' => [$card->exists ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=8000,max_height=8000'],
            'color' => ['required', Rule::in(array_keys(HomeCard::COLORS))],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'credit_title' => ['nullable', 'string', 'max:255'],
            'credit_author' => ['nullable', 'string', 'max:255'],
            'credit_licence' => ['nullable', 'string', 'max:100'],
            'credit_licence_url' => ['nullable', 'url:http,https', 'max:255'],
            'credit_source' => ['nullable', 'url:http,https', 'max:500'],
        ], $this->linkMessages(), ['title' => 'Titre', 'photo' => 'Photo', 'color' => 'Couleur', 'sort_order' => 'Position']);

        $data = $this->withChosenUrl($data);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $data['image'] = 'storage/'.$this->resizeImage($request->file('photo'), 1000)->store('cards', 'public');

            // Le crédit de l’ancienne photo ne doit pas rester sur la nouvelle.
            if ($card->exists && collect(HomeCard::CREDITS)->every(fn (string $field): bool => ($data[$field] ?? null) === $card->$field)) {
                $data = [...$data, ...array_fill_keys(HomeCard::CREDITS, null)];
            }
        }

        return $data;
    }
}
