<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\ChangeRequest;
use App\Models\ContactMessage;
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
        // Un chef de service arrive directement sur son service.
        if ($request->user()->cannot('admin')) {
            return redirect()->route('admin.services.edit', $request->user()->service);
        }

        return view('admin.dashboard', [
            'stats' => [
                'Messages et réclamations' => [ContactMessage::count(), 'admin.messages'],
                'Modifications à valider' => [ChangeRequest::pending()->count(), 'admin.changes'],
                'Annonces' => [Announcement::count(), 'admin.announcements'],
                'Pages' => [Page::count(), 'admin.pages'],
                'Actualités' => [Article::count(), 'admin.articles'],
                'Services' => [Service::count(), 'admin.services'],
                'Professionnels' => [Practitioner::count(), 'admin.practitioners'],
                'Établissements' => [Establishment::count(), 'admin.establishments'],
                'Comptes des chefs de service' => [User::where('is_admin', false)->count(), 'admin.users'],
            ],
        ]);
    }
}
