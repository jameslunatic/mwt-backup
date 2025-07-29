<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Media;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::with('uploader')->orderByDesc('uploaded_at')->paginate(20);
        return Inertia::render('Admin/Media/Index', [
            'media' => $media,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Media/Upload');
    }

    public function store(Request $request): RedirectResponse
    {
        // Assume file upload logic is handled elsewhere (e.g., a service or trait)
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'alt' => 'nullable|string|max:255',
            'type' => 'required|string',
            'file' => 'required|file',
        ]);
        $data['uploaded_by'] = Auth::id();
        $data['uploaded_at'] = now();
        // File storage logic should be here
        // $data['file'] = $request->file('file')->store('media', 'public');
        Media::create($data);
        return redirect()->route('admin.media.index')->with('success', 'Media uploaded successfully.');
    }

    public function show(Media $media)
    {
        return Inertia::render('Admin/Media/Show', [
            'item' => $media,
        ]);
    }

    public function edit(Media $media)
    {
        return Inertia::render('Admin/Media/Edit', [
            'item' => $media,
        ]);
    }

    public function update(Request $request, Media $media): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'alt' => 'nullable|string|max:255',
            'type' => 'required|string',
        ]);
        $media->update($data);
        return redirect()->route('admin.media.index')->with('success', 'Media updated successfully.');
    }

    public function destroy(Media $media): RedirectResponse
    {
        $media->delete();
        return redirect()->route('admin.media.index')->with('success', 'Media deleted successfully.');
    }
}
