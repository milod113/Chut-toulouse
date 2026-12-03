<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Establishment;
use App\Models\HomeCard;
use App\Models\Practitioner;
use App\Models\Service;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'cards' => HomeCard::where('is_active', true)->orderBy('sort_order')->get(),
            'articles' => Article::orderByDesc('published_at')->take(4)->get(),
            'establishments' => Establishment::orderBy('name')->take(4)->get(),
        ]);
    }

    public function services(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $category = $request->query('categorie');

        $services = Service::with('establishment')
            ->when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('category', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")))
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Service::whereNotNull('category')->distinct()->orderBy('category')->pluck('category');

        return view('pages.services.index', compact('services', 'categories', 'q', 'category'));
    }

    public function service(Service $service)
    {
        $service->load('establishment', 'practitioners');

        return view('pages.services.show', compact('service'));
    }

    public function practitioners(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $practitioners = Practitioner::with('service')
            ->when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('last_name', 'like', "%{$q}%")
                ->orWhere('first_name', 'like', "%{$q}%")
                ->orWhere('specialty', 'like', "%{$q}%")))
            ->orderBy('last_name')
            ->paginate(12)
            ->withQueryString();

        return view('pages.practitioners', compact('practitioners', 'q'));
    }

    public function establishments()
    {
        return view('pages.establishments.index', [
            'establishments' => Establishment::withCount('services')->orderBy('name')->get(),
        ]);
    }

    public function establishment(Establishment $establishment)
    {
        $establishment->load('services');

        return view('pages.establishments.show', compact('establishment'));
    }

    public function articles()
    {
        return view('pages.articles.index', [
            'articles' => Article::orderByDesc('published_at')->paginate(9),
        ]);
    }

    public function article(Article $article)
    {
        return view('pages.articles.show', compact('article'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $results = collect();

        if ($q !== '') {
            $results = [
                'Services' => Service::where('name', 'like', "%{$q}%")->orWhere('category', 'like', "%{$q}%")->take(10)->get()
                    ->map(fn ($s) => ['title' => $s->name, 'meta' => $s->category, 'url' => route('services.show', $s)]),
                'Professionnels' => Practitioner::where('last_name', 'like', "%{$q}%")->orWhere('specialty', 'like', "%{$q}%")->take(10)->get()
                    ->map(fn ($p) => ['title' => $p->full_name, 'meta' => $p->specialty, 'url' => route('practitioners', ['q' => $p->last_name])]),
                'Établissements' => Establishment::where('name', 'like', "%{$q}%")->take(10)->get()
                    ->map(fn ($e) => ['title' => $e->name, 'meta' => $e->address, 'url' => route('establishments.show', $e)]),
                'Actualités' => Article::where('title', 'like', "%{$q}%")->take(10)->get()
                    ->map(fn ($a) => ['title' => $a->title, 'meta' => $a->published_at?->translatedFormat('d F Y'), 'url' => route('articles.show', $a)]),
            ];
        }

        return view('pages.search', compact('q', 'results'));
    }
}
