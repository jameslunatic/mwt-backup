<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Gallery;
use App\Http\Requests\Admin\StoreGalleryRequest;
use App\Http\Requests\Admin\UpdateGalleryRequest;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderByDesc('created_at')->paginate(15);
        return Inertia::render('Admin/Gallery/Index', [
            'galleries' => $galleries,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Gallery/Create');
    }

    public function store(StoreGalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Gallery::create($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery created successfully.');
    }

    public function show(Gallery $gallery)
    {
        return Inertia::render('Admin/Gallery/Show', [
            'gallery' => $gallery,
            'metaTitle' => $gallery->title,
            'metaDescription' => str()->limit(strip_tags($gallery->description), 150),
            'metaImage' => $gallery->cover_image,
        ]);
    }

    public function edit(Gallery $gallery)
    {
        return Inertia::render('Admin/Gallery/Edit', [
            'gallery' => $gallery,
        ]);
    }

    public function update(UpdateGalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validated();
        $gallery->update($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery updated successfully.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery deleted successfully.');
    }
}
