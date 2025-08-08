<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\SeoController;

Route::get('/', function () {
    return Inertia::render('Public/Home');
})->name('home');

Route::get('/contact', function () {
    return Inertia::render('Public/Contact');
})->name('contact');

Route::get('/TheMunicipality', function () {
    return Inertia::render('Public/TheMunicipality');
})->name('TheMunicipality');

Route::get('/BarangayAnayan', function () {
    return Inertia::render('Public/BarangayAnayan');
})->name('BarangayAnayan');

Route::get('/BarangayBinanwaanan', function () {
    return Inertia::render('Public/BarangayBinanwaanan');
})->name('BarangayBinanwaanan');

Route::get('/BarangayBinongbong', function () {
    return Inertia::render('Public/BarangayBinongbong');
})->name('BarangayBinongbong');

Route::get('/BarangayCadlan', function () {
    return Inertia::render('Public/BarangayCadlan');
})->name('BarangayCadlan');

Route::get('/BarangayCaroyroyan', function () {
    return Inertia::render('Public/BarangayCaroyroyan');
})->name('BarangayCaroyroyan');

Route::get('/Attractions', function () {
    return Inertia::render('Public/Attractions');
})->name('Attractions');

Route::get('/Awards&Recognition', function () {
    return Inertia::render('Public/Awards&Recognition');
})->name('Awards&Recognition');

Route::get('/Office-Executive', function () {
    return Inertia::render('Public/Office-Executive');
})->name('Office-Executive');

Route::get('/Office-Legislative', function () {
    return Inertia::render('Public/Office-Legislative');
})->name('Office-Legislative');

Route::get('/NGA-FireStation', function () {
    return Inertia::render('Public/NGA-FireStation');
})->name('NGA-FireStation');

Route::get('/NGA-PoliceStation', function () {
    return Inertia::render('Public/NGA-PoliceStation');
})->name('NGA-PoliceStation');

Route::get('/NGA-Comelec', function () {
    return Inertia::render('Public/NGA-Comelec');
})->name('NGA-Comelec');

Route::get('/NGA-DepEd', function () {
    return Inertia::render('Public/NGA-DepEd');
})->name('NGA-DepEd');

Route::get('/NGA-DILG', function () {
    return Inertia::render('Public/NGA-DILG');
})->name('NGA-DILG');

Route::get('/NGA-DTINegosyoCenter', function () {
    return Inertia::render('Public/NGA-DTINegosyoCenter');
})->name('NGA-DTINegosyoCenter');

Route::get('/TransparencySeal', function () {
    return Inertia::render('Public/TransparencySeal');
})->name('TransparencySeal');

Route::get('/CertificateOfRegistration', function () {
    return Inertia::render('Public/CertificateOfRegistration');
})->name('CertificateOfRegistration');

Route::get('/SafetySeal', function () {
    return Inertia::render('Public/SafetySeal');
})->name('SafetySeal');

Route::get('/CitizensCharter', function () {
    return Inertia::render('Public/CitizensCharter');
})->name('CitizensCharter');

Route::get('/Archives', function () {
    return Inertia::render('Public/Archives');
})->name('Archives');

Route::get('/BusinessPermit', function () {
    return Inertia::render('Public/BusinessPermit');
})->name('BusinessPermit');

Route::get('/BuildingPermit', function () {
    return Inertia::render('Public/BuildingPermit');
})->name('BuildingPermit');

Route::get('/RealPropertyTax', function () {
    return Inertia::render('Public/RealPropertyTax');
})->name('RealPropertyTax');

Route::get('/HealthServices', function () {
    return Inertia::render('Public/HealthServices');
})->name('HealthServices');

Route::get('/SocialServices', function () {
    return Inertia::render('Public/SocialServices');
})->name('SocialServices');

Route::get('/EducationPrograms', function () {
    return Inertia::render('Public/EducationPrograms');
})->name('EducationPrograms');

Route::get('/Administrative&ExecutiveOrder', function () {
    return Inertia::render('Public/Administrative&ExecutiveOrder');
})->name('Administrative&ExecutiveOrder');

Route::get('/Executive&AdministrativeOrder', function () {
    return Inertia::render('Public/Executive&AdministrativeOrder');
})->name('Executive&AdministrativeOrder');

Route::get('/OnlineServices', function () {
    return Inertia::render('Public/OnlineServices');
})->name('OnlineServices');

Route::get('/DownloadableForms', function () {
    return Inertia::render('Public/DownloadableForms');
})->name('DownloadableForms');

Route::get('/MunicipalEvents', function () {
    return Inertia::render('Public/MunicipalEvents');
})->name('MunicipalEvents');

Route::get('/AboutUs', function () {
    return Inertia::render('Public/AboutUs');
})->name('AboutUs');

Route::get('/NGA', function () {
    return Inertia::render('Public/NGA');
})->name('NGA');

Route::get('/TransparencyLanding', function () {
    return Inertia::render('Public/TransparencyLanding');
})->name('TransparencyLanding');

Route::get('/Products&Services', function () {
    return Inertia::render('Public/Products&Services');
})->name('Products&Services');

Route::get('/Offices', function () {
    return Inertia::render('Public/Offices');
})->name('Offices');

Route::get('/OriginFiesta', function () {
    return Inertia::render('Public/OriginFiesta');
})->name('OriginFiesta');

Route::get('/OriginFiesta', function () {
    return Inertia::render('Public/OriginFiesta');
})->name('OriginFiesta');

Route::get('/HistoryMunicipality', function () {
    return Inertia::render('Public/HistoryMunicipality');
})->name('HistoryMunicipality');

Route::get('/BarangayLanding', function () {
    return Inertia::render('Public/BarangayLanding');
})->name('BarangayLanding');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



// --- Admin CMS Routes ---
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // Site Settings Routes
        Route::get('sitesettings', [App\Http\Controllers\Admin\SiteSettingController::class, 'index'])->name('sitesettings.index');
        Route::get('sitesettings/create', [App\Http\Controllers\Admin\SiteSettingController::class, 'create'])->name('sitesettings.create');
        Route::post('sitesettings', [App\Http\Controllers\Admin\SiteSettingController::class, 'store'])->name('sitesettings.store');
        Route::get('sitesettings/edit', [App\Http\Controllers\Admin\SiteSettingController::class, 'edit'])->name('sitesettings.edit');
        Route::patch('sitesettings', [App\Http\Controllers\Admin\SiteSettingController::class, 'update'])->name('sitesettings.update');
        Route::get('sitesettings/{siteSetting}', [App\Http\Controllers\Admin\SiteSettingController::class, 'show'])->name('sitesettings.show');
        Route::delete('sitesettings/{siteSetting}', [App\Http\Controllers\Admin\SiteSettingController::class, 'destroy'])->name('sitesettings.destroy');
        
        // Photo Upload Route
        Route::post('media/upload', [App\Http\Controllers\Admin\MediaController::class, 'uploadPhoto'])->name('media.upload');
        
        // Resource controllers
        Route::resources([
            'news' => 'App\\Http\\Controllers\\Admin\\NewsController',
            'events' => 'App\\Http\\Controllers\\Admin\\EventController',
            'gallery' => 'App\\Http\\Controllers\\Admin\\GalleryController',
            'officials' => 'App\\Http\\Controllers\\Admin\\OfficialController',
            'departments' => 'App\\Http\\Controllers\\Admin\\DepartmentController',
            'downloads' => 'App\\Http\\Controllers\\Admin\\DownloadController',
            'bids' => 'App\\Http\\Controllers\\Admin\\BidController',
            'transparencydocs' => 'App\\Http\\Controllers\\Admin\\TransparencyDocController',
            'pages' => 'App\\Http\\Controllers\\Admin\\PageController',
            'users' => 'App\\Http\\Controllers\\Admin\\UserController',
            'media' => 'App\\Http\\Controllers\\Admin\\MediaController',
            'barangays' => 'App\\Http\\Controllers\\Admin\\BarangayController',
            'awards' => 'App\\Http\\Controllers\\Admin\\AwardsController',
            'albums' => 'App\\Http\\Controllers\\Admin\\AlbumController',
        ]);

        // Album Images Routes
        Route::delete('albums/{album}/images/{image}', [App\Http\Controllers\Admin\AlbumController::class, 'destroyImage'])
            ->name('albums.images.destroy');
            
        Route::put('albums/{album}/set-cover/{image}', [App\Http\Controllers\Admin\AlbumController::class, 'setAsCover'])
            ->name('albums.set-cover');
    
        // Redirect /admin/transparency to /admin/transparencydocs for consistency
        Route::redirect('transparency', 'transparencydocs');

        Route::get('components-demo', function () {
            return Inertia::render('Admin/ComponentsDemo');
        })->name('admin.components-demo');
    });

// --- Public Site Routes ---
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// API Routes for public content
Route::get('/api/news', [App\Http\Controllers\PublicController::class, 'getNews'])->name('api.news');
Route::get('/api/events', [App\Http\Controllers\PublicController::class, 'getEvents'])->name('api.events');

// Public content routes
Route::get('/news', [App\Http\Controllers\PublicController::class, 'listNews'])->name('public.news.index');
Route::get('/news/{news:slug}', [App\Http\Controllers\PublicController::class, 'showNews'])->name('public.news.show');
Route::get('/events', [App\Http\Controllers\PublicController::class, 'listEvents'])->name('public.events.index');
Route::get('/events/{event:slug}', [App\Http\Controllers\PublicController::class, 'showEvent'])->name('public.events.show');


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('/{any?}', [App\Http\Controllers\PublicController::class, 'show'])
    ->where('any', '.*')
    ->name('public.catchall');
