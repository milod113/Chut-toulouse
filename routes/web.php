<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ChangeRequestController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CoreValueController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DirectionController as AdminDirectionController;
use App\Http\Controllers\Admin\DirectionSections\CompetitionController;
use App\Http\Controllers\Admin\DirectionSections\DocumentController;
use App\Http\Controllers\Admin\DirectionSections\EventController;
use App\Http\Controllers\Admin\DirectionSections\MemberController;
use App\Http\Controllers\Admin\DirectionSections\NewsController;
use App\Http\Controllers\Admin\DirectionSections\PhotoController;
use App\Http\Controllers\Admin\DirectionSections\TenderController;
use App\Http\Controllers\Admin\DirectionSections\TrainingController;
use App\Http\Controllers\Admin\DirectionSections\UnitController as DirectionUnitController;
use App\Http\Controllers\Admin\EstablishmentController;
use App\Http\Controllers\Admin\HomeCardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MapPointController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\PatientGuideController as AdminPatientGuideController;
use App\Http\Controllers\Admin\PoleController;
use App\Http\Controllers\Admin\PractitionerController;
use App\Http\Controllers\Admin\QuickLinkController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceSections\ActController;
use App\Http\Controllers\Admin\ServiceSections\GuideController as ServiceGuideController;
use App\Http\Controllers\Admin\ServiceSections\PhotoController as ServicePhotoController;
use App\Http\Controllers\Admin\ServiceSections\PublicationController;
use App\Http\Controllers\Admin\ServiceSections\StaffController;
use App\Http\Controllers\Admin\ServiceSections\UnitController;
use App\Http\Controllers\Admin\ServiceSections\WorkController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DirectionController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PatientGuideController;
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
Route::get('/a-propos', [PageController::class, 'about'])->name('about');
Route::get('/langue/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return redirect()->back(fallback: route('home'));
})->whereIn('locale', ['fr', 'ar'])->name('locale');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,10')->name('contact.store');
Route::get('/directions', [DirectionController::class, 'index'])->name('directions.index');
Route::get('/directions/{direction}', [DirectionController::class, 'show'])->name('directions.show');
Route::get('/appels-d-offres', [NoticeController::class, 'index'])->defaults('kind', 'tender')->name('tenders.index');
Route::get('/concours', [NoticeController::class, 'index'])->defaults('kind', 'competition')->name('competitions.index');
Route::get('/formations', [NoticeController::class, 'index'])->defaults('kind', 'training')->name('trainings.index');
Route::get('/agenda', [NoticeController::class, 'index'])->defaults('kind', 'event')->name('events.index');
Route::get('/nos-valeurs', [PageController::class, 'values'])->name('values');
Route::get('/guides-patients', [PatientGuideController::class, 'index'])->name('guides');
Route::get('/plan-d-acces', [PageController::class, 'access'])->name('access');
Route::get('/credits-photos', [PageController::class, 'credits'])->name('credits');
Route::get('/plan-du-site', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/pages/{page}', [PageController::class, 'show'])->name('pages.show');
Route::view('/en-construction', 'pages.placeholder')->name('placeholder');

Route::redirect('/login', '/admin/connexion');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/connexion', [LoginController::class, 'create'])->name('login');
        Route::post('/connexion', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    });

    // Administrateurs et chefs de service
    Route::middleware(['auth', 'can:panel'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');
        Route::get('/mot-de-passe', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/mot-de-passe', [PasswordController::class, 'update'])->middleware('throttle:5,1')->name('password.update');

        Route::get('/demandes', [ChangeRequestController::class, 'index'])->name('changes.index');
        Route::delete('/demandes/{change}', [ChangeRequestController::class, 'cancel'])->name('changes.cancel');
        Route::get('/demandes/{change}/fichier/{field}', [ChangeRequestController::class, 'file'])->name('changes.file');

        // Une direction n’accède qu’à sa propre fiche
        Route::middleware('can:manage-direction,direction')->group(function () {
            Route::resource('directions', AdminDirectionController::class)->only('edit', 'update');

            foreach (['units' => DirectionUnitController::class, 'members' => MemberController::class, 'news' => NewsController::class, 'documents' => DocumentController::class, 'photos' => PhotoController::class, 'tenders' => TenderController::class, 'competitions' => CompetitionController::class, 'trainings' => TrainingController::class, 'events' => EventController::class] as $section => $controller) {
                Route::resource("directions.{$section}", $controller)->except('show')->parameters([$section => 'record']);
            }
        });

        // Un chef de service n’accède qu’à son propre service
        Route::middleware('can:manage-service,service')->group(function () {
            Route::resource('services', ServiceController::class)->only('edit', 'update');

            foreach (['units' => UnitController::class, 'practitioners' => StaffController::class, 'acts' => ActController::class, 'works' => WorkController::class, 'publications' => PublicationController::class, 'photos' => ServicePhotoController::class, 'guides' => ServiceGuideController::class] as $section => $controller) {
                Route::resource("services.{$section}", $controller)->except('show')->parameters([$section => 'record']);
            }
        });
    });

    // Administrateurs seulement
    Route::middleware(['auth', 'can:admin'])->group(function () {
        Route::get('/reglages', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/reglages', [SettingController::class, 'update'])->name('settings.update');
        Route::resource('cards', HomeCardController::class)->except('show');
        Route::resource('quick-links', QuickLinkController::class)->except('show');
        Route::resource('menu-items', MenuItemController::class)->except('show');
        Route::put('/map-points/plan', [MapPointController::class, 'updatePlan'])->name('map-points.plan');
        Route::resource('map-points', MapPointController::class)->except('show');
        Route::resource('pages', AdminPageController::class)->except('show');
        Route::resource('articles', ArticleController::class)->except('show');
        Route::resource('services', ServiceController::class)->only('index', 'create', 'store', 'destroy');
        Route::resource('poles', PoleController::class)->except('show');
        Route::resource('guides', AdminPatientGuideController::class)->except('show');
        Route::resource('core-values', CoreValueController::class)->except('show');
        Route::resource('practitioners', PractitionerController::class)->except('show');
        Route::resource('establishments', EstablishmentController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
        Route::resource('directions', AdminDirectionController::class)->only('index', 'create', 'store', 'destroy');
        Route::resource('announcements', AnnouncementController::class)->except('show');
        Route::resource('messages', ContactMessageController::class)->only('index', 'show', 'update', 'destroy');
        Route::post('/demandes/{change}/approuver', [ChangeRequestController::class, 'approve'])->name('changes.approve');
        Route::post('/demandes/{change}/refuser', [ChangeRequestController::class, 'reject'])->name('changes.reject');
    });
});
