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
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'motto' => 'required|string',
            'municipality_gallery' => 'nullable|array',
            'municipality_gallery.*.name' => 'required|string|max:255',
            'municipality_gallery.*.excerpt' => 'required|string',
            'municipality_gallery.*.category' => 'required|string|max:100',
            'municipality_gallery.*.image' => 'nullable|string',
        ]);

        $data = $validated;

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

        $municipality->update($data);

        return redirect()->route('admin.sitesettings.index')
                        ->with('success', 'Municipality information updated successfully.');
    }
}
