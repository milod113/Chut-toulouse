<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', ['announcements' => Announcement::latest('id')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.announcements.form', ['announcement' => new Announcement(['is_active' => true, 'level' => 'Information'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Announcement::create($this->validated($request));

        return redirect()->route('admin.announcements.index')->with('status', 'Annonce : ajout enregistré.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', ['announcement' => $announcement]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($this->validated($request));

        return redirect()->route('admin.announcements.index')->with('status', 'Annonce : modification enregistrée.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', 'Annonce : suppression effectuée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:255'],
            'message_ar' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255', 'regex:#\A(https?://|/(?!/))#'],
            'level' => ['required', Rule::in(Announcement::LEVELS)],
            'starts_on' => ['nullable', 'date'],
            'ends_on' => ['nullable', 'date', Rule::when($request->filled('starts_on'), ['after_or_equal:starts_on'])],
        ], [
            'url.regex' => 'Le lien doit commencer par https://, http:// ou / (page du site).',
            'ends_on.after_or_equal' => 'La date de fin doit suivre la date de début.',
        ], ['message' => 'Message', 'level' => 'Importance']);

        return [...$data, 'is_active' => $request->boolean('is_active')];
    }
}
