<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function sitemap(): View
    {
        return view('pages.sitemap', [
            'sections' => Page::orderBy('id')->get(['title', 'title_ar', 'slug', 'section'])->groupBy(fn (Page $page): string => $page->section ?? 'Autres pages'),
        ]);
    }

    public function show(Page $page): View
    {
        return view('pages.info', [
            'page' => $page,
            'otherPages' => Page::where('section', $page->section)->whereKeyNot($page->getKey())->orderBy('id')->get(['title', 'title_ar', 'slug']),
        ]);
    }
}
