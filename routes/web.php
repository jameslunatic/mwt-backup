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

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// --- Admin CMS Routes ---
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/', function () {
            return Inertia::render('Admin/Dashboard');
        })->name('dashboard');
        // Resource controllers (to be implemented)
        Route::resources([
            'news' => 'App\\Http\\Controllers\\Admin\\NewsController',
            'events' => 'App\\Http\\Controllers\\Admin\\EventController',
            'gallery' => 'App\\Http\\Controllers\\Admin\\GalleryController',
            'officials' => 'App\\Http\\Controllers\\Admin\\OfficialController',
            'departments' => 'App\\Http\\Controllers\\Admin\\DepartmentController',
            'downloads' => 'App\\Http\\Controllers\\Admin\\DownloadController',
            'bids' => 'App\\Http\\Controllers\\Admin\\BidController',
            'transparency' => 'App\\Http\\Controllers\\Admin\\TransparencyController',
            'pages' => 'App\\Http\\Controllers\\Admin\\PageController',
            'users' => 'App\\Http\\Controllers\\Admin\\UserController',
            'media' => 'App\\Http\\Controllers\\Admin\\MediaController',
            'settings' => 'App\\Http\\Controllers\\Admin\\SettingController',
        ]);
    });

// --- Public Site Routes ---
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('/{any?}', [App\Http\Controllers\PublicController::class, 'show'])
    ->where('any', '.*')
    ->name('public.catchall');
