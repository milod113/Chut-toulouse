<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = collect(config('admin.resources'))->map(fn ($r, $key) => [
            'key' => $key,
            'label' => $r['label'],
            'icon' => $r['icon'] ?? 'arrow',
            'count' => $r['model']::count(),
        ]);

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestArticles' => Article::orderByDesc('published_at')->take(5)->get(),
        ]);
    }
}
