<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ResizesImages;
use App\Http\Controllers\Controller;
use App\Models\HomeCard;
use App\Models\MapPoint;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MapPointController extends Controller
{
    use ResizesImages;

    public function index(): View
    {
        return view('admin.map.index', ['points' => MapPoint::numbered()]);
    }

    /**
     * L’image du plan et la position GPS du site.
     */
    public function updatePlan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plan' => ['nullable', ...self::IMAGE_RULES],
            'map_latitude' => ['nullable', 'required_with:map_longitude', 'numeric', 'between:-90,90'],
            'map_longitude' => ['nullable', 'required_with:map_latitude', 'numeric', 'between:-180,180'],
        ], attributes: ['plan' => 'Plan', 'map_latitude' => 'Latitude', 'map_longitude' => 'Longitude']);

        foreach (['map_latitude', 'map_longitude'] as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => isset($data[$key]) ? (float) $data[$key] : null]);
        }

        if ($request->hasFile('plan') || $request->boolean('remove_plan')) {
            HomeCard::deleteUpload(config('hopital.site_plan'));
            $path = $request->hasFile('plan') ? 'storage/'.$this->resizeImage($request->file('plan'), 2400)->store('settings', 'public') : null;
            Setting::updateOrCreate(['key' => 'site_plan'], ['value' => $path]);
        }

        return redirect()->route('admin.map-points.index')->with('status', 'Plan d’accès : modification enregistrée.');
    }

    public function create(): View
    {
        return $this->form(new MapPoint(['kind' => 'building', 'sort_order' => MapPoint::max('sort_order') + 1]));
    }

    public function store(Request $request): RedirectResponse
    {
        MapPoint::create($this->validated($request));

        return redirect()->route('admin.map-points.index')->with('status', 'Repère : ajout enregistré.');
    }

    public function edit(MapPoint $mapPoint): View
    {
        return $this->form($mapPoint);
    }

    public function update(Request $request, MapPoint $mapPoint): RedirectResponse
    {
        $mapPoint->update($this->validated($request));

        return redirect()->route('admin.map-points.index')->with('status', 'Repère : modification enregistrée.');
    }

    public function destroy(MapPoint $mapPoint): RedirectResponse
    {
        $mapPoint->delete();

        return redirect()->route('admin.map-points.index')->with('status', 'Repère : suppression effectuée.');
    }

    private function form(MapPoint $point): View
    {
        return view('admin.map.form', ['point' => $point]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'kind' => ['required', Rule::in(array_keys(MapPoint::KINDS))],
            'name' => ['required', 'string', 'max:255'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:255'],
            'x' => ['nullable', 'required_with:y', 'numeric', 'between:0,100'],
            'y' => ['nullable', 'required_with:x', 'numeric', 'between:0,100'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], [
            'x.required_with' => 'Placez le repère en cliquant sur le plan, ou videz les deux positions.',
            'y.required_with' => 'Placez le repère en cliquant sur le plan, ou videz les deux positions.',
        ], ['kind' => 'Nature', 'name' => 'Nom', 'sort_order' => 'Position dans la liste']);
    }
}
