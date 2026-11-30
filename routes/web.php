<?php

use App\Http\Controllers\Admin;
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
Route::view('/en-construction', 'pages.placeholder')->name('placeholder');

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/connexion', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/connexion', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/deconnexion', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [Admin\ProfileController::class, 'edit'])->name('profile');
        Route::put('/profil', [Admin\ProfileController::class, 'update']);

        Route::get('/{resource}', [Admin\ResourceController::class, 'index'])->name('resource.index');
        Route::get('/{resource}/creer', [Admin\ResourceController::class, 'create'])->name('resource.create');
        Route::post('/{resource}', [Admin\ResourceController::class, 'store'])->name('resource.store');
        Route::get('/{resource}/{id}/modifier', [Admin\ResourceController::class, 'edit'])->name('resource.edit');
        Route::put('/{resource}/{id}', [Admin\ResourceController::class, 'update'])->name('resource.update');
        Route::delete('/{resource}/{id}', [Admin\ResourceController::class, 'destroy'])->name('resource.destroy');
    });
});
