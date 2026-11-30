<?php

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
