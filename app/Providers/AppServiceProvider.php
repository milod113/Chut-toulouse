<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\ChangeRequest;
use App\Models\ContactMessage;
use App\Models\Direction;
use App\Models\MenuItem;
use App\Models\QuickLink;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('panel', fn (User $user): bool => $user->is_admin === true || $user->service_id !== null || $user->direction_id !== null);
        Gate::define('manage-service', fn (User $user, Service $service): bool => $user->is_admin === true || $user->service_id === $service->id);
        Gate::define('manage-direction', fn (User $user, Direction $direction): bool => $user->is_admin === true || $user->direction_id === $direction->id);
        Gate::define('manage-change', fn (User $user, ChangeRequest $change): bool => $user->is_admin === true
            || ($change->service_id !== null && $user->service_id === $change->service_id)
            || ($change->direction_id !== null && $user->direction_id === $change->direction_id));

        View::composer('partials.announcements', function ($view) {
            $order = array_flip(Announcement::LEVELS);

            // Les plus urgentes en premier.
            $view->with('announcements', Announcement::current()->latest('id')->get()->sortByDesc(fn (Announcement $a): int => $order[$a->level] ?? 0));
        });

        View::composer('layouts.admin', function ($view) {
            $view->with('pendingChanges', Gate::allows('admin') ? ChangeRequest::pending()->count() : 0);
            $view->with('newMessages', Gate::allows('admin') ? ContactMessage::where('status', 'Nouveau')->count() : 0);
        });

        View::composer(['pages.home', 'partials.header'], function ($view) {
            $view->with('quickLinks', QuickLink::orderBy('sort_order')->orderBy('id')->get());
        });

        View::composer(['partials.header', 'partials.footer'], function ($view) {
            $view->with('mainMenu', MenuItem::roots(MenuItem::MAIN)->with('children.children')->get());
            $view->with('topLinks', MenuItem::roots(MenuItem::TOP)->get());
        });
    }
}
