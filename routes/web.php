<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EstablishmentController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PractitionerController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceSections\ActController;
use App\Http\Controllers\Admin\ServiceSections\PublicationController;
use App\Http\Controllers\Admin\ServiceSections\StaffController;
use App\Http\Controllers\Admin\ServiceSections\UnitController;
use App\Http\Controllers\Admin\ServiceSections\WorkController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/services', [SiteController::class, 'services'])->name('services.index');
Route::get('/services/{service}', [SiteController::class, 'service'])->name('services.show');
Route::get('/professionnels', [SiteController::class, 'practitioners'])->name('practitioners');
Route::get('/etablissements', [SiteController::class, 'establishments'])->name('establishments.index');
Route::get('/etablissements/{establishment}', [SiteController::class, 'establishment'])->name('establishments.show');
Route::get('/actualites', [SiteController::class, 'articles'])->name('articles.index');
Route::get('/actualites/{article}', [SiteController::class, 'article'])->name('articles.show');
Route::get('/recherche', [SiteController::class, 'search'])->name('search');
Route::view('/a-propos', 'pages.about')->name('about');
Route::get('/langue/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return redirect()->back(fallback: route('home'));
})->whereIn('locale', ['fr', 'ar'])->name('locale');
Route::view('/credits-photos', 'pages.credits')->name('credits');
Route::get('/plan-du-site', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/pages/{page}', [PageController::class, 'show'])->name('pages.show');
Route::view('/en-construction', 'pages.placeholder')->name('placeholder');

Route::redirect('/login', '/admin/connexion');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/connexion', [LoginController::class, 'create'])->name('login');
        Route::post('/connexion', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    });

    Route::middleware(['auth', 'can:admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');
        Route::resource('pages', AdminPageController::class)->except('show');
        Route::resource('articles', ArticleController::class)->except('show');
        Route::resource('services', ServiceController::class)->except('show');

        foreach (['units' => UnitController::class, 'practitioners' => StaffController::class, 'acts' => ActController::class, 'works' => WorkController::class, 'publications' => PublicationController::class] as $section => $controller) {
            Route::resource("services.{$section}", $controller)->except('show')->parameters([$section => 'record']);
        }

        Route::resource('practitioners', PractitionerController::class)->except('show');
        Route::resource('establishments', EstablishmentController::class)->except('show');
    });
});
