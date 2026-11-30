<?php

namespace App\Providers;

use App\Models\QuickLink;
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
