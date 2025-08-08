<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    /**
     * The transparency documents that belong to the tag.
     */
    public function transparencyDocs()
    {
        return $this->belongsToMany(TransparencyDoc::class, 'transparency_doc_tag');
    }

    /**
     * Generate a URL-friendly slug from the tag's name.
     */
    public static function createSlug($name)
    {
        $slug = Str::slug($name);
        $count = static::whereRaw("slug RLIKE '^" . $slug . "(-[0-9]+)?$'")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }
}
