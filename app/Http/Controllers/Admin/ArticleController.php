<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesSlugs;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\Finder\SplFileInfo;

class ArticleController extends Controller
{
    use GeneratesSlugs;

    public function index(): View
    {
        return view('admin.articles.index', ['articles' => Article::orderByDesc('published_at')->paginate(20)]);
    }

    public function create(): View
    {
        return $this->form(new Article);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Article::create([...$data, 'slug' => $this->uniqueSlug(Article::class, $data['title'])]);

        return redirect()->route('admin.articles.index')->with('status', 'Actualité : ajout enregistré.');
    }

    public function edit(Article $article): View
    {
        return $this->form($article);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $article->update($this->validated($request));

        return redirect()->route('admin.articles.index')->with('status', 'Actualité : modification enregistrée.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Actualité : suppression effectuée.');
    }

    private function form(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'content' => $this->toText($article->body),
            'contentAr' => $this->toText($article->body_ar),
            'images' => $this->images(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title_ar' => ['nullable', 'string', 'max:255'],
            'category_ar' => ['nullable', 'string', 'max:255'],
            'excerpt_ar' => ['nullable', 'string', 'max:1000'],
            'content_ar' => ['nullable', 'string', 'max:20000'],
            'title' => ['required', 'string', 'max:255'],
            'direction_id' => ['nullable', 'exists:directions,id'],
            'category' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string', 'max:20000'],
            'image' => ['required', Rule::in(array_keys($this->images()))],
            'published_at' => ['required', 'date'],
        ]);

        $data['body'] = $this->toHtml($data['content']);
        $data['body_ar'] = filled($data['content_ar'] ?? null) ? $this->toHtml($data['content_ar']) : null;
        unset($data['content'], $data['content_ar']);

        return $data;
    }

    /**
     * @return array<string, string>
     */
    private function images(): array
    {
        return collect(File::files(public_path('images')))
            ->mapWithKeys(fn (SplFileInfo $file): array => ['images/'.$file->getFilename() => $file->getFilename()])
            ->all();
    }

    /**
     * Le texte saisi est échappé : seuls les paragraphes et retours à la ligne deviennent du HTML.
     */
    private function toHtml(string $text): string
    {
        return collect(preg_split('/(\r?\n){2,}/', trim($text)))
            ->map(fn (string $paragraph): string => '<p>'.nl2br(e($paragraph), false).'</p>')
            ->implode('');
    }

    private function toText(?string $html): string
    {
        $text = str_replace(["<br>\r\n", "<br>\n", '<br>', '</p>'], ["\n", "\n", "\n", "\n\n"], (string) $html);

        return trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5));
    }
}
