<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\ChangeRequest;
use App\Models\ContactMessage;
use App\Models\Direction;
use App\Models\Establishment;
use App\Models\Page;
use App\Models\Practitioner;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        // Un chef de service ou une direction arrive directement sur sa fiche.
        if ($request->user()->cannot('admin')) {
            return $request->user()->service
                ? redirect()->route('admin.services.edit', $request->user()->service)
                : redirect()->route('admin.directions.edit', $request->user()->direction);
        }

        return view('admin.dashboard', [
            'stats' => [
                'Messages et réclamations' => [ContactMessage::count(), 'admin.messages'],
                'Modifications à valider' => [ChangeRequest::pending()->count(), 'admin.changes'],
                'Annonces' => [Announcement::count(), 'admin.announcements'],
                'Pages' => [Page::count(), 'admin.pages'],
                'Actualités' => [Article::count(), 'admin.articles'],
                'Directions' => [Direction::count(), 'admin.directions'],
                'Services' => [Service::count(), 'admin.services'],
                'Professionnels' => [Practitioner::count(), 'admin.practitioners'],
                'Établissements' => [Establishment::count(), 'admin.establishments'],
                'Comptes' => [User::where('is_admin', false)->count(), 'admin.users'],
            ],
        ]);
    }
}
