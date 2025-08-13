<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'slug', 
        'description', 
        'image',
        'images',
        'thumbnails',
        'category',
        'tags',
        'published_at',
        'status',
        'album_id'
    ];

    protected $casts = [
        'images' => 'array',
        'thumbnails' => 'array',
        'tags' => 'array',
        'published_at' => 'datetime',
    ];

    /**
     * Get the album that owns the gallery image
     */
    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    /**
     * Get all images including main image and additional images
     */
    public function getAllImagesAttribute()
    {
        $allImages = [];
        
        if ($this->image) {
            $allImages[] = $this->image;
        }
        
        if ($this->images) {
            $allImages = array_merge($allImages, $this->images);
        }
        
        return $allImages;
    }

    /**
     * Get thumbnail for a given image
     */
    public function getThumbnail($imagePath)
    {
        return $this->thumbnails[$imagePath] ?? $imagePath;
    }
}
