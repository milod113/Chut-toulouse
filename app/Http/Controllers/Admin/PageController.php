<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlugs;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    use GeneratesSlugs;

    private const PHONES = '/\A\s*([^|\r\n]+\|[ \t]*\+?[0-9][0-9 ]*(\r?\n\s*|\s*\z))*\z/';

    public function index(): View
    {
        return view('admin.pages.index', ['pages' => Page::orderBy('id')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.pages.form', ['page' => new Page]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Page::create([...$data, 'slug' => $this->uniqueSlug(Page::class, $data['title'])]);

        return redirect()->route('admin.pages.index')->with('status', 'Page : ajout enregistré.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', ['page' => $page]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $page->update($this->validated($request));

        return redirect()->route('admin.pages.index')->with('status', 'Page : modification enregistrée.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        abort_if($page->is_locked, 403, 'Cette page est liée au menu du site.');

        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Page : suppression effectuée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title_ar' => ['nullable', 'string', 'max:255'],
            'summary_ar' => ['nullable', 'string', 'max:255'],
            'phones_ar' => ['nullable', 'string', 'max:2000', 'regex:'.self::PHONES],
            'content_ar' => ['nullable', 'string', 'max:30000'],
            'title' => ['required', 'string', 'max:255'],
            'section' => ['nullable', Rule::in(Page::SECTIONS)],
            'summary' => ['nullable', 'string', 'max:255'],
            'phones' => ['nullable', 'string', 'max:2000', 'regex:'.self::PHONES],
            'content' => ['required', 'string', 'max:30000'],
        ], [
            'phones.regex' => 'Écrivez un numéro par ligne, sous la forme : Libellé | numéro.',
            'phones_ar.regex' => 'Numéros en arabe : un par ligne, sous la forme : Libellé | numéro.',
        ]);

        return [...$data, 'is_validated' => $request->boolean('is_validated')];
    }
}
