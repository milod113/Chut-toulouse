<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlugs;
use App\Http\Controllers\Admin\Concerns\RequestsApproval;
use App\Http\Controllers\Controller;
use App\Models\ChangeRequest;
use App\Models\Direction;
use App\Models\Notice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DirectionController extends Controller
{
    use GeneratesSlugs;
    use RequestsApproval;

    /** Champs réservés à l’administrateur. */
    private const ADMIN_ONLY = ['name', 'name_ar', 'sort_order', 'director_id'];

    private const LABELS = [
        'description' => 'Mot du directeur et présentation', 'description_ar' => 'Présentation (arabe)',
        'missions' => 'Missions', 'missions_ar' => 'Missions (arabe)',
        'location' => 'Localisation', 'location_ar' => 'Localisation (arabe)',
        'phone' => 'Téléphone', 'email' => 'Adresse e-mail',
        'reception_hours' => 'Horaires de réception', 'reception_hours_ar' => 'Horaires (arabe)',
    ];

    public function index(): View
    {
        return view('admin.directions.index', ['directions' => Direction::orderBy('sort_order')->orderBy('name')->paginate(20)]);
    }

    public function create(): View
    {
        return $this->form(new Direction(['sort_order' => 0]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $direction = Direction::create([...$data, 'slug' => $this->uniqueSlug(Direction::class, $data['name'])]);

        return redirect()->route('admin.directions.edit', $direction)->with('status', 'Direction : ajout enregistré.');
    }

    public function edit(Request $request, Direction $direction): View
    {
        return $this->form($this->withPendingValues($request, $direction, ChangeRequest::PRESENTATION, $direction));
    }

    public function update(Request $request, Direction $direction): RedirectResponse
    {
        $data = $this->validated($request, $direction);

        if ($request->user()->can('admin')) {
            $direction->update($data);
            $message = 'Direction : modification enregistrée.';
        } else {
            $fields = array_map(fn (string $label): array => ['label' => $label], self::LABELS);
            $message = $this->submitForApproval($request, $direction, ChangeRequest::PRESENTATION, $direction, $data, [], $fields)
                ? 'Présentation : demande envoyée à l’administrateur. Elle sera publiée après validation.'
                : 'Présentation : aucune modification à envoyer.';
        }

        return redirect()->route('admin.directions.edit', $direction)->with('status', $message);
    }

    public function destroy(Direction $direction): RedirectResponse
    {
        // Supprimés un à un pour effacer aussi leurs fichiers. Les actualités restent en ligne.
        ChangeRequest::where('direction_id', $direction->id)->get()->each->delete();
        $direction->members->each->delete();
        $direction->documents->each->delete();
        $direction->photos->each->delete();
        Notice::where('direction_id', $direction->id)->get()->each->delete();
        $direction->delete();

        return redirect()->route('admin.directions.index')->with('status', 'Direction : suppression effectuée.');
    }

    private function form(Direction $direction): View
    {
        return view('admin.directions.form', [
            'direction' => $direction,
            'members' => $direction->exists ? $direction->members()->get()->pluck('full_name', 'id') : [],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Direction $direction = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'director_id' => ['nullable', Rule::exists('direction_members', 'id')->where('direction_id', $direction?->id ?? 0)],
            'description' => ['nullable', 'string', 'max:5000'],
            'description_ar' => ['nullable', 'string', 'max:5000'],
            'missions' => ['nullable', 'string', 'max:5000'],
            'missions_ar' => ['nullable', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'location_ar' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'reception_hours' => ['nullable', 'string', 'max:255'],
            'reception_hours_ar' => ['nullable', 'string', 'max:255'],
        ];

        if ($request->user()->cannot('admin')) {
            $rules = Arr::except($rules, self::ADMIN_ONLY);
        }

        return $request->validate($rules);
    }
}
