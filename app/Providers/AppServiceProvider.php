<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Models\Barangay;
use App\Models\Models\Page;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Inertia::share([
            'auth' => fn () => [
                'user' => Auth::user(),
            ],
            'activeBarangays' => function () {
                // Fetch only active barangays, ordered by name, with only necessary columns
                return Barangay::where('is_active', true)
                    ->orderBy('name')
                    ->select('name', 'slug')
                    ->get();
            },
            'ngaPages' => function () {
                // Fetch only published NGA pages with minimal data needed for navigation
                return Page::where('status', 'published')
                    ->orderBy('display_title')
                    ->select('id', 'slug', 'display_title', 'title', 'logo')
                    ->get();
            },
        ]);
    }
}
