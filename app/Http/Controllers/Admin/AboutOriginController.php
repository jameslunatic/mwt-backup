<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\AboutOrigin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AboutOriginController extends Controller
{
    public function index()
    {
        $origin = AboutOrigin::first();

        return Inertia::render('Admin/About/Origin/Index', [
            'origin' => $origin,
        ]);
    }

    public function edit()
    {
        $origin = AboutOrigin::first();

        return Inertia::render('Admin/About/Origin/Edit', [
            'origin' => $origin,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $origin = AboutOrigin::first();

        $validated = $request->validate([
            'primary_image' => 'nullable|array',
            'primary_image.title' => 'nullable|string|max:255',
            'primary_image.excerpt' => 'nullable|string',
            'primary_image.image' => 'nullable|string',
            'origins' => 'nullable|array',
            'origins.*.time_period_name' => 'nullable|string|max:255',
            'origins.*.year_span' => 'nullable|string|max:100',
            'origins.*.image' => 'nullable|string',
            'origins.*.image_excerpt' => 'nullable|string',
            'origins.*.description' => 'nullable|string',
            'historical_foundation' => 'nullable|array',
            'historical_foundation.*.year' => 'nullable|string|max:50',
            'historical_foundation.*.description' => 'nullable|string',
            'patron_saint' => 'nullable|array',
            'patron_saint.description' => 'nullable|string',
            'patron_saint.image' => 'nullable|string',
            'patron_saint.image_excerpt' => 'nullable|string',
            'religious_info' => 'nullable|array',
            'religious_info.religious_observances' => 'nullable|array',
            'religious_info.spiritual_significance' => 'nullable|string',
            'traditions_customs' => 'nullable|array',
            'traditions_customs.description' => 'nullable|string',
            'traditions_customs.image' => 'nullable|string',
            'traditions_customs.image_excerpt' => 'nullable|string',
            'modern_celebrations' => 'nullable|array',
            'modern_celebrations.description' => 'nullable|string',
            'modern_celebrations.community_involvement' => 'nullable|string',
            'fiesta_gallery' => 'nullable|array',
            'fiesta_gallery.*.title' => 'nullable|string|max:255',
            'fiesta_gallery.*.image' => 'nullable|string',
            'fiesta_gallery.*.image_excerpt' => 'nullable|string',
            'fiesta_gallery.*.category' => 'nullable|string|max:100',
        ]);

        $origin->update($validated);

        return redirect()->route('admin.about.origin.index')
                        ->with('success', 'Origin and fiesta information updated successfully.');
    }
}
