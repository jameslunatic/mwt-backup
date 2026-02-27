<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\AboutMunicipality;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AboutMunicipalityController extends Controller
{
    public function index()
    {
        $municipality = AboutMunicipality::first();

        return Inertia::render('Admin/About/Municipality/Index', [
            'municipality' => $municipality,
        ]);
    }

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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'motto' => 'required|string',
            'municipality_gallery' => 'nullable|array',
            'municipality_gallery.*.name' => 'required|string|max:255',
            'municipality_gallery.*.excerpt' => 'required|string',
            'municipality_gallery.*.category' => 'required|string|max:100',
            'municipality_gallery.*.image' => 'nullable|string',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($municipality->image) {
                Storage::disk('public')->delete($municipality->image);
            }

            $path = $request->file('image')->store('about-municipality', 'public');
            $validated['image'] = Storage::url($path);
        }

        $municipality->update($validated);

        return redirect()->route('admin.about.municipality.index')
                        ->with('success', 'Municipality information updated successfully.');
    }
}
