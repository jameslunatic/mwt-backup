<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Album;
use App\Http\Requests\Admin\StoreAlbumRequest;
use App\Http\Requests\Admin\UpdateAlbumRequest;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::orderByDesc('created_at')->paginate(15);
        return Inertia::render('Admin/Album/Index', [
            'albums' => $albums,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Album/Create');
    }

    public function store(StoreAlbumRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Album::create($data);
        return redirect()->route('admin.album.index')->with('success', 'Album created successfully.');
    }

    public function show(Album $album)
    {
        return Inertia::render('Admin/Album/Show', [
            'album' => $album,
            'galleries' => $album->galleries()->paginate(15),
            'metaTitle' => $album->title,
            'metaDescription' => str()->limit(strip_tags($album->description), 150),
            'metaImage' => $album->cover_image,
        ]);
    }

    public function edit(Album $album)
    {
        return Inertia::render('Admin/Album/Edit', [
            'album' => $album,
        ]);
    }

    public function update(UpdateAlbumRequest $request, Album $album): RedirectResponse
    {
        $data = $request->validated();
        $album->update($data);
        return redirect()->route('admin.album.index')->with('success', 'Album updated successfully.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        $album->delete();
        return redirect()->route('admin.album.index')->with('success', 'Album deleted successfully.');
    }
}
