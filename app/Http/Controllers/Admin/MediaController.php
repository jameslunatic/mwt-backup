<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Media;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'alt' => 'nullable|string|max:255',
            'type' => 'required|string',
            'file' => 'required|file',
        ]);
        $data['uploaded_by'] = Auth::id();
        $data['uploaded_at'] = now();
        
        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('media', $filename, 'public');
            
            $data['filename'] = $filename;
            $data['original_name'] = $file->getClientOriginalName();
            $data['file_path'] = $path;
            $data['file_size'] = $file->getSize();
            $data['mime_type'] = $file->getMimeType();
            $data['url'] = Storage::disk('public')->url($path);
        }
        
        Media::create($data);
        return redirect()->route('admin.media.index')->with('success', 'Media uploaded successfully.');
    }

    public function uploadPhoto(Request $request): JsonResponse
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        try {
            $file = $request->file('photo');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('photos', $filename, 'public');
            
            $media = Media::create([
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_by' => Auth::id(),
                'uploaded_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'url' => asset('storage/' . $path),
                'media_id' => $media->id,
                'message' => 'Photo uploaded successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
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
        try {
            // Get the file path
            $filePath = $media->file_path;
            
            // Delete the physical file from storage if it exists
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                $deleted = Storage::disk('public')->delete($filePath);
                if (!$deleted) {
                    \Log::warning("Failed to delete file: {$filePath}");
                }
            }
            
            // Delete the database record
            $media->delete();
            
            return redirect()->route('admin.media.index')->with('success', 'Media deleted successfully.');
            
        } catch (\Exception $e) {
            \Log::error('Error deleting media: ' . $e->getMessage());
            return redirect()->route('admin.media.index')->with('error', 'Failed to delete media. Please try again.');
        }
    }
}
