<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\AboutMunicipality;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Str;

class AboutMunicipalityController extends Controller
{
    // public function index()
    // {
    //     $municipality = AboutMunicipality::first();

    //     return Inertia::render('Admin/About/Municipality/Index', [
    //         'municipality' => $municipality,
    //     ]);
    // }

    public function edit()
    {
        $municipality = AboutMunicipality::first();

        return Inertia::render('Admin/About/Municipality/Edit', [
            'municipality' => $municipality,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $municipality = AboutMunicipality::first();

        $validated = $request->validate([
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'motto' => 'required|string',
            'municipality_gallery' => 'nullable|array',
            'municipality_gallery.*.name' => 'required|string|max:255',
            'municipality_gallery.*.excerpt' => 'required|string',
            'municipality_gallery.*.category' => 'required|string|max:100',
            // AboutMunicipalityController.php - updated validation rule
            'municipality_gallery.*.image' => 'nullable',
        ]);

        $data = $validated;
        $existing = $municipality->toArray();

        // Handle image upload
        if ($request->hasFile('image')) {
            try {
                $imageFile = $request->file('image');
                $filename = time() . '_' . uniqid() . '_' . $imageFile->getClientOriginalName();
                $path = $imageFile->storeAs('about-municipality', $filename, 'public');

                if ($path) {
                    // Delete old image if exists
                    if ($municipality->image && Storage::disk('public')->exists(str_replace('/storage/', '', $municipality->image))) {
                        Storage::disk('public')->delete(str_replace('/storage/', '', $municipality->image));
                    }

                    $data['image'] = '/storage/' . $path;
                }
            } catch (\Exception $e) {
                return redirect()->back()->withErrors(['image' => 'Failed to upload image.']);
            }
        }

        // Handle Municipality Gallery Array
        if (!empty($data['municipality_gallery'])) {
            foreach ($data['municipality_gallery'] as $idx => &$item) {
                // If a new file is uploaded for this specific index
                if ($request->hasFile("municipality_gallery.$idx.image")) {
                    $file = $request->file("municipality_gallery.$idx.image");
                    $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('about-municipality/gallery', $filename, 'public');
                    if ($path) {
                        $item['image'] = '/storage/' . $path;
                    }
                }
                // If no new file, but we have an existing image path in the database, preserve it
                // This relies on $item['image'] matching the existing path, which is fixed in the Vue change
                elseif (empty($item['image']) && isset($existing['municipality_gallery'][$idx]['image'])) {
                    $item['image'] = $existing['municipality_gallery'][$idx]['image'];
                }
            }
        }

        $municipality->update($data);

        return redirect()->route('admin.sitesettings.index')
                        ->with('success', 'Municipality information updated successfully.');
    }
}
