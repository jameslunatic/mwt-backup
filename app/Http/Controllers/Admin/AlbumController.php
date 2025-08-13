<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Album;
use App\Http\Requests\Admin\StoreAlbumRequest;
use App\Http\Requests\Admin\UpdateAlbumRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::withCount('images')
            ->orderByDesc('created_at')
            ->paginate(15);
            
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
        try {
            $data = $request->validated();
            
            // Handle file uploads
            if ($request->hasFile('cover_image')) {
                $coverImage = $request->file('cover_image');
                $coverPath = $coverImage->store('albums/covers', 'public');
                $data['cover_image'] = $coverPath;
            }
            
            // Create the album
            $album = Album::create($data);
            
            // Handle multiple images
            if ($request->hasFile('images')) {
                $images = [];
                foreach ($request->file('images') as $image) {
                    $path = $image->store('albums/images', 'public');
                    $images[] = [
                        'image_path' => $path,
                        'album_id' => $album->id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                
                // Insert all images at once
                if (!empty($images)) {
                    DB::table('album_images')->insert($images);
                }
            }
            
            return redirect()->route('admin.albums.index')->with('success', 'Album created successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating album: ' . $e->getMessage());
            return back()->with('error', 'Failed to create album. Please try again.');
        }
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
        try {
            $data = $request->validated();
            
            // Handle cover image update
            if ($request->hasFile('cover_image')) {
                // Delete old cover image if exists
                if ($album->cover_image && Storage::disk('public')->exists($album->cover_image)) {
                    Storage::disk('public')->delete($album->cover_image);
                }
                
                $coverImage = $request->file('cover_image');
                $coverPath = $coverImage->store('albums/covers', 'public');
                $data['cover_image'] = $coverPath;
            }
            
            // Update album data
            $album->update($data);
            
            // Handle new images
            if ($request->hasFile('images')) {
                $images = [];
                foreach ($request->file('images') as $image) {
                    $path = $image->store('albums/images', 'public');
                    $images[] = [
                        'image_path' => $path,
                        'album_id' => $album->id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                
                if (!empty($images)) {
                    DB::table('album_images')->insert($images);
                }
            }
            
            return redirect()->route('admin.albums.index')
                ->with('success', 'Album updated successfully.');
                
        } catch (\Exception $e) {
            Log::error('Error updating album: ' . $e->getMessage());
            return back()->with('error', 'Failed to update album. Please try again.');
        }
    }

    public function destroy(Album $album): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            // Delete album images from storage
            $images = $album->images()->pluck('image_path')->toArray();
            foreach ($images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    Storage::disk('public')->delete($image);
                }
            }
            
            // Delete cover image if exists
            if ($album->cover_image && Storage::disk('public')->exists($album->cover_image)) {
                Storage::disk('public')->delete($album->cover_image);
            }
            
            // Delete album and related images from database
            $album->images()->delete();
            $album->delete();
            
            DB::commit();
            
            return redirect()->route('admin.albums.index')
                ->with('success', 'Album deleted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting album: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete album. Please try again.');
        }
    }

    /**
     * Delete an image from an album
     *
     * @param Album $album
     * @param int $image
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyImage(Album $album, $image)
    {
        try {
            $image = $album->images()->findOrFail($image);
            
            // Delete image file from storage
            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
            
            // Delete image record from database
            $image->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error deleting album image: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete image.'
            ], 500);
        }
    }

    /**
     * Set an image as the album cover
     *
     * @param Album $album
     * @param int $image
     * @return \Illuminate\Http\JsonResponse
     */
    public function setAsCover(Album $album, $image)
    {
        try {
            $image = $album->images()->findOrFail($image);
            
            // Update album cover
            $album->update([
                'cover_image' => $image->image_path
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Cover image updated successfully.',
                'cover_image' => $image->image_path
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error setting album cover: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to set cover image.'
            ], 500);
        }
    }
}
