<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\ChangeRequest;
use App\Models\ContactMessage;
use App\Models\QuickLink;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('admin', fn (User $user): bool => $user->is_admin === true);
        // Accès à l’espace d’administration : administrateur ou chef de service.
        Gate::define('panel', fn (User $user): bool => $user->is_admin === true || $user->service_id !== null);
        Gate::define('manage-service', fn (User $user, Service $service): bool => $user->is_admin === true || $user->service_id === $service->id);

        View::composer('partials.announcements', function ($view) {
            $order = array_flip(Announcement::LEVELS);

            // Les plus urgentes en premier.
            $view->with('announcements', Announcement::current()->latest('id')->get()->sortByDesc(fn (Announcement $a): int => $order[$a->level] ?? 0));
        });

        View::composer('layouts.admin', function ($view) {
            $view->with('pendingChanges', Gate::allows('admin') ? ChangeRequest::pending()->count() : 0);
            $view->with('newMessages', Gate::allows('admin') ? ContactMessage::where('status', 'Nouveau')->count() : 0);
        });

        // Les liens "En 1 clic" sont disponibles dans toutes les vues (barre mobile, accueil, footer)
        View::composer('*', function ($view) {
            static $links = null;
            if ($links === null) {
                $links = Schema::hasTable('quick_links')
                    ? QuickLink::orderBy('sort_order')->get()
                    : collect();
            }
            $view->with('quickLinks', $links);
        });
    }
}
