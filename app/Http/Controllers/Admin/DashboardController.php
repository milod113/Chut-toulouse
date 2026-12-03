<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Establishment;
use App\Models\Page;
use App\Models\Practitioner;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'Pages' => [Page::count(), 'admin.pages'],
                'Actualités' => [Article::count(), 'admin.articles'],
                'Services' => [Service::count(), 'admin.services'],
                'Professionnels' => [Practitioner::count(), 'admin.practitioners'],
                'Établissements' => [Establishment::count(), 'admin.establishments'],
            ],
        ]);
    }
}
