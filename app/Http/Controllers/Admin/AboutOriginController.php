<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\AboutOrigin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Str;

class AboutOriginController extends Controller
{
    private function storeImage($imageFile)
    {
        if (!$imageFile) {
            return null;
        }

        try {
            $filename = time() . '_' . uniqid() . '_' . $imageFile->getClientOriginalName();
            $path = $imageFile->storeAs('about-origin', $filename, 'public');
            return $path ? '/storage/' . $path : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    // public function index()
    // {
    //     $origin = AboutOrigin::first();

    //     return Inertia::render('Admin/About/Origin/Index', [
    //         'origin' => $origin,
    //     ]);
    // }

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
            'primary_image.image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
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
            'patron_saint.image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'patron_saint.image_excerpt' => 'nullable|string',
            'religious_info' => 'nullable|array',
            'religious_info.religious_observances' => 'nullable|array',
            'religious_info.spiritual_significance' => 'nullable|string',
            'traditions_customs' => 'nullable|array',
            'traditions_customs.description' => 'nullable|string',
            'traditions_customs.image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'traditions_customs.image_excerpt' => 'nullable|string',
            'modern_celebrations' => 'nullable|array',
            'modern_celebrations.description' => 'nullable|string',
            'modern_celebrations.community_involvement' => 'nullable|string',
            'fiesta_gallery' => 'nullable|array',
            'fiesta_gallery.*.title' => 'nullable|string|max:255',
            'fiesta_gallery.*.image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'fiesta_gallery.*.image_excerpt' => 'nullable|string',
            'fiesta_gallery.*.category' => 'nullable|string|max:100',
        ]);

        $data = $validated;

        // Handle primary_image.image file upload
        if ($request->hasFile('primary_image.image')) {
            $storedPath = $this->storeImage($request->file('primary_image.image'));
            if ($storedPath) {
                $data['primary_image']['image'] = $storedPath;
            }
        }

        // Handle patron_saint.image file upload
        if ($request->hasFile('patron_saint.image')) {
            $storedPath = $this->storeImage($request->file('patron_saint.image'));
            if ($storedPath) {
                $data['patron_saint']['image'] = $storedPath;
            }
        }

        // Handle traditions_customs.image file upload
        if ($request->hasFile('traditions_customs.image')) {
            $storedPath = $this->storeImage($request->file('traditions_customs.image'));
            if ($storedPath) {
                $data['traditions_customs']['image'] = $storedPath;
            }
        }

        // Handle fiesta_gallery images
        if ($request->hasFile('fiesta_gallery')) {
            foreach ($request->file('fiesta_gallery', []) as $index => $galleryItem) {
                if (isset($galleryItem['image']) && $galleryItem['image']) {
                    $storedPath = $this->storeImage($galleryItem['image']);
                    if ($storedPath && isset($data['fiesta_gallery'][$index])) {
                        $data['fiesta_gallery'][$index]['image'] = $storedPath;
                    }
                }
            }
        }

        $origin->update($data);

        return redirect()->route('admin.sitesettings.index')
                        ->with('success', 'Origin and fiesta information updated successfully.');
    }
}
