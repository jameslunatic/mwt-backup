<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Models\Category;
use App\Models\Models\Tag;

class Download extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'excerpt',
        'file',
        'icon_path',
        'status',
        'category',
        'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'status' => 'string',
        'file' => 'array',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_download')->withTimestamps();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'download_tag')->withTimestamps();
    }
}
