<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_image',
        'status',
        'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
    
    public function images()
    {
        return $this->hasMany(AlbumImage::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
