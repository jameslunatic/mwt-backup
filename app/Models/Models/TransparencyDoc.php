<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransparencyDoc extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'file', 'category', 'published_at', 'tags'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * The tags that belong to the transparency document.
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'transparency_doc_tag');
    }

    /**
     * Get the list of tag names for the document.
     */
    public function getTagListAttribute()
    {
        return $this->tags->pluck('name')->toArray();
    }

    /**
     * Sync tags for the document.
     */
    public function syncTags($tags)
    {
        if (empty($tags)) {
            return $this->tags()->detach();
        }

        $tagIds = [];
        foreach ($tags as $tagName) {
            $tagName = trim($tagName);
            if (empty($tagName)) continue;
            
            $tag = Tag::firstOrCreate(
                ['slug' => Tag::createSlug($tagName)],
                ['name' => $tagName]
            );
            
            $tagIds[] = $tag->id;
        }

        $this->tags()->sync($tagIds);
    }
}
