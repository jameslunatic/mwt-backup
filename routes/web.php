<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\SeoController;

Route::get('/', function () {
    return Inertia::render('Public/Home');
})->name('home');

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
        
    // Resource controllers (implemented)
    Route::resources([
        'news' => 'App\\Http\\Controllers\\Admin\\NewsController',
        'events' => 'App\\Http\\Controllers\\Admin\\EventController',
        'gallery' => 'App\\Http\\Controllers\\Admin\\GalleryController',
        'officials' => 'App\\Http\\Controllers\\Admin\\OfficialController',
        'departments' => 'App\\Http\\Controllers\\Admin\\DepartmentController',
        'downloads' => 'App\\Http\\Controllers\\Admin\\DownloadController',
        'bids' => 'App\\Http\\Controllers\\Admin\\BidController',
        'transparency' => 'App\\Http\\Controllers\\Admin\\TransparencyDocController',
        'pages' => 'App\\Http\\Controllers\\Admin\\PageController',
        'users' => 'App\\Http\\Controllers\\Admin\\UserController',
        'media' => 'App\\Http\\Controllers\\Admin\\MediaController',
        //'settings' => 'App\\Http\\Controllers\\Admin\\SettingController',
    ]);
    
    // Redirect /admin/transparencydocs to /admin/transparency
    Route::redirect('transparencydocs', 'transparency');
    });

// --- Public Site Routes ---
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('/{any?}', [App\Http\Controllers\PublicController::class, 'show'])
    ->where('any', '.*')
    ->name('public.catchall');
