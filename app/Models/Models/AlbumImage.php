<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlbumImage extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'album_id',
        'image_path',
        'caption',
        'order',
    ];

    /**
     * Get the album that owns the image.
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }
}
