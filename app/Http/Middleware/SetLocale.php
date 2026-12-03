<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Applique la langue choisie par le visiteur. L’administration reste en français.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->is('admin', 'admin/*') ? 'fr' : $request->session()->get('locale', 'fr');

        app()->setLocale($locale);
        Carbon::setLocale($locale === 'ar' ? 'ar_DZ' : $locale);

        return $next($request);
    }
}
