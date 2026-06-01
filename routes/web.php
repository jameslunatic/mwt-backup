<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\OfficialController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\BidController;
use App\Http\Controllers\Admin\TransparencyDocController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\BarangayController;
use App\Http\Controllers\Admin\AwardsController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\AboutMunicipalityController;
use App\Http\Controllers\Admin\AboutOriginController;
use App\Http\Controllers\Admin\AboutHistoryController;


Route::get('/', function () {
    $controller = new PublicController();
    $data = $controller->getHomeData();

    return Inertia::render('Public/Home', $data);
})->name('home');

Route::get('/contact', function () {
    return Inertia::render('Public/Contact');
})->name('contact');

Route::get('/TheMunicipality', [PublicController::class, 'showTheMunicipality'])
    ->name('TheMunicipality');

Route::get('/OriginFiesta', [PublicController::class, 'showOriginFiesta'])
    ->name('OriginFiesta');

Route::get('/HistoryMunicipality', [PublicController::class, 'showHistoryMunicipality'])
    ->name('HistoryMunicipality');

// Remove indiv brgy routes soon (Cadlan as old format)
Route::get('/BarangayCadlan', function () {
    return Inertia::render('Public/BarangayCadlan');
})->name('BarangayCadlan');

Route::get('/Attractions', function () {
    return Inertia::render('Public/Attractions');
})->name('Attractions');

Route::get('/Awards&Recognition', [App\Http\Controllers\PublicController::class, 'listAwards'])
    ->name('Awards&Recognition');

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

Route::get('/TransparencySeal', function (\Illuminate\Http\Request $request) {
    // Default to the transparency category
    $request->merge(['category' => 'transparency']);
    return app(\App\Http\Controllers\PublicController::class)->listTransparencyDocs($request);
})->name('TransparencySeal');

Route::get('/CertificateOfRegistration', function (\Illuminate\Http\Request $request) {
    $request->merge(['category' => 'registration']);
    return app(\App\Http\Controllers\PublicController::class)->listTransparencyDocs($request);
})->name('CertificateOfRegistration');

Route::get('/SafetySeal', function (\Illuminate\Http\Request $request) {
    $request->merge(['category' => 'safety']);
    return app(\App\Http\Controllers\PublicController::class)->listTransparencyDocs($request);
})->name('SafetySeal');

Route::get('/CitizensCharter', function (\Illuminate\Http\Request $request) {
    $request->merge(['category' => 'citizencharter']);
    return app(\App\Http\Controllers\PublicController::class)->listTransparencyDocs($request);
})->name('CitizensCharter');

Route::get('/Archives', function () {
    //return Inertia::render('Public/Archives');
    return app(\App\Http\Controllers\PublicController::class)->getArchives();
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

// Route::get('/DownloadableForms', function () {
//     return Inertia::render('Public/DownloadableForms');
// })->name('DownloadableForms');

Route::get('/MunicipalEvents', function () {
    return Inertia::render('Public/MunicipalEvents');
})->name('MunicipalEvents');

Route::get('/AboutUs', function () {
    return Inertia::render('Public/AboutUs');
})->name('AboutUs');



Route::get('/TransparencyLanding', function () {
    return Inertia::render('Public/TransparencyLanding');
})->name('TransparencyLanding');

Route::get('/Products&Services', function () {
    return Inertia::render('Public/Products&Services');
})->name('Products&Services');

Route::get('/Offices', function () {
    return Inertia::render('Public/Offices');
})->name('Offices');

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
        Route::middleware('admin')->group(function () {
            Route::get('sitesettings', [App\Http\Controllers\Admin\SiteSettingController::class, 'index'])->name('sitesettings.index');
            Route::get('sitesettings/create', [App\Http\Controllers\Admin\SiteSettingController::class, 'create'])->name('sitesettings.create');
            Route::post('sitesettings', [App\Http\Controllers\Admin\SiteSettingController::class, 'store'])->name('sitesettings.store');
            Route::get('sitesettings/edit', [App\Http\Controllers\Admin\SiteSettingController::class, 'edit'])->name('sitesettings.edit');
            Route::patch('sitesettings', [App\Http\Controllers\Admin\SiteSettingController::class, 'update'])->name('sitesettings.update');
            Route::get('sitesettings/{siteSetting}', [App\Http\Controllers\Admin\SiteSettingController::class, 'show'])->name('sitesettings.show');
            Route::delete('sitesettings/{siteSetting}', [App\Http\Controllers\Admin\SiteSettingController::class, 'destroy'])->name('sitesettings.destroy');
        });

        // About Routes
        Route::prefix('about')->name('about.')->group(function () {
            // Route::get('municipality', [App\Http\Controllers\Admin\AboutMunicipalityController::class, 'index'])->name('sitesettings.index');
            Route::get('municipality/edit', [App\Http\Controllers\Admin\AboutMunicipalityController::class, 'edit'])->name('municipality.edit');
            Route::patch('municipality', [App\Http\Controllers\Admin\AboutMunicipalityController::class, 'update'])->name('municipality.update');

            // Route::get('origin', [App\Http\Controllers\Admin\AboutOriginController::class, 'index'])->name('sitesettings.index');
            Route::get('origin/edit', [App\Http\Controllers\Admin\AboutOriginController::class, 'edit'])->name('origin.edit');
            Route::patch('origin', [App\Http\Controllers\Admin\AboutOriginController::class, 'update'])->name('origin.update');

            // Route::get('history', [App\Http\Controllers\Admin\AboutHistoryController::class, 'index'])->name('sitesettings.index');
            Route::get('history/edit', [App\Http\Controllers\Admin\AboutHistoryController::class, 'edit'])->name('history.edit');
            Route::patch('history', [App\Http\Controllers\Admin\AboutHistoryController::class, 'update'])->name('history.update');
        });

        // Photo Upload Route
        Route::post('media/upload', [App\Http\Controllers\Admin\MediaController::class, 'uploadPhoto'])->name('media.upload');

    Route::patch('news/{news}/status', [NewsController::class, 'updateStatus'])
        ->name('news.status');

        // Resource controllers (implemented)
    Route::resources([
        'news' => NewsController::class,
        'events' => EventController::class,
        'gallery' => GalleryController::class,
        'officials' => OfficialController::class,
        'departments' => DepartmentController::class,
        'downloads' => DownloadController::class,
        'transparencydocs' => TransparencyDocController::class,
        'pages' => PageController::class,
        'media' => MediaController::class,
        'barangays' => BarangayController::class,
        'awards' => AwardsController::class,
        'orders' => OrdersController::class,
        // 'settings' => SettingController::class,-
    ]);

    // Admin-only resources
    Route::resource('bids', BidController::class)->middleware('admin');
    Route::resource('users', UserController::class)->middleware('admin');



    // Redirect /admin/transparencydocs to /admin/transparency
    //Route::redirect('transparencydocs', 'transparency');
    });

// --- Public Site Routes ---
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// API Routes for public content
Route::get('/api/news', [App\Http\Controllers\PublicController::class, 'getNews'])->name('api.news');
Route::get('/api/events', [App\Http\Controllers\PublicController::class, 'getEvents'])->name('api.events');
Route::get('/api/downloads', [App\Http\Controllers\PublicController::class, 'getDownloads'])->name('api.downloads');
Route::get('/api/orders', [App\Http\Controllers\PublicController::class, 'getOrders'])->name('api.orders');
Route::get('/api/transparencydocs', [App\Http\Controllers\PublicController::class, 'getTransparencyDocs'])->name('api.transparencydocs');

// Public content routes
Route::get('/news', [App\Http\Controllers\PublicController::class, 'listNews'])->name('public.news.index');
Route::get('/news/{news:slug}', [App\Http\Controllers\PublicController::class, 'showNews'])->name('public.news.show');
Route::get('/events', [App\Http\Controllers\PublicController::class, 'listEvents'])->name('public.events.index');
Route::get('/events/{event:slug}', [App\Http\Controllers\PublicController::class, 'showEvent'])->name('public.events.show');

// --- Public Barangay Routes ---
Route::get('/barangays', [App\Http\Controllers\PublicController::class, 'listBarangays'])->name('public.barangays.index');
Route::get('/barangays/{barangay:slug}', [App\Http\Controllers\PublicController::class, 'showBarangay'])->name('public.barangay.show');

// --- Public Downloadables Routes ---
Route::get('/downloadableforms', [App\Http\Controllers\PublicController::class, 'listDownloads'])->name('public.downloadableforms.index');
Route::get('/downloadableforms/{download:slug}', [App\Http\Controllers\PublicController::class, 'showDownload'])->name('public.downloadableforms.show');
Route::get('/downloadableforms/{download:slug}/file', [App\Http\Controllers\PublicController::class, 'serveDownloadFile'])->name('public.downloadableforms.file');
Route::get('/downloadableforms/{download:slug}/download', [App\Http\Controllers\PublicController::class, 'downloadDownloadFile'])->name('public.downloadableforms.download');

// --- Public Orders Routes ---
Route::get('/orders', [App\Http\Controllers\PublicController::class, 'listOrders'])->name('public.orders.index');
Route::get('/orders/{order:slug}', [App\Http\Controllers\PublicController::class, 'showOrder'])->name('public.orders.show');

// --- Public Transparency Docs Routes ---
//Route::get('/transparencydocs', [App\Http\Controllers\PublicController::class, 'listTransparencyDocs'])->name('public.transparencydocs.index');
Route::get('/transparencydocs/{transparencydoc:slug}', [App\Http\Controllers\PublicController::class, 'showTransparencyDoc'])->name('public.transparencydocs.show');

// --- Public NGA Pages Routes ---
Route::get('/NGA', [App\Http\Controllers\PublicController::class, 'listPage'])->name('public.page.index');
Route::get('/NGA/{page:slug}', [App\Http\Controllers\PublicController::class, 'showPage'])->name('public.page.show');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('/{any?}', [App\Http\Controllers\PublicController::class, 'show'])
    ->where('any', '.*')
    ->name('public.catchall');
