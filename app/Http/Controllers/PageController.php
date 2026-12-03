<?php

namespace App\Http\Controllers;

use App\Models\CoreValue;
use App\Models\HomeCard;
use App\Models\MapPoint;
use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function sitemap(): View
    {
        return view('pages.sitemap', [
            'sections' => Page::whereNotIn('slug', Page::OWN_ADDRESS)->orderBy('id')->get(['title', 'title_ar', 'slug', 'section'])->groupBy(fn (Page $page): string => $page->section ?? 'Autres pages'),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['page' => Page::firstWhere('slug', Page::ABOUT)]);
    }

    public function access(): View
    {
        return view('pages.access', ['points' => MapPoint::numbered()]);
    }

    public function credits(): View
    {
        return view('pages.credits', ['cards' => HomeCard::where('is_active', true)->whereNotNull('credit_author')->orderBy('sort_order')->get()]);
    }

    public function values(): View
    {
        return view('pages.values', [
            'page' => Page::firstWhere('slug', Page::VALUES),
            'values' => CoreValue::where('is_visible', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function show(Page $page): View
    {
        if ($page->slug === Page::ABOUT) {
            return $this->about();
        }

        if ($page->slug === Page::VALUES) {
            return $this->values();
        }

        return view('pages.info', [
            'page' => $page,
            'otherPages' => Page::where('section', $page->section)->whereNotIn('slug', Page::OWN_ADDRESS)->whereKeyNot($page->getKey())->orderBy('id')->get(['title', 'title_ar', 'slug']),
        ]);
    }
}
