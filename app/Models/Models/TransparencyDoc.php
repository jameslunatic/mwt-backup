<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class TransparencyDoc extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'file',
        'category',
        'subcategory',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'category' => 'string',
        'subcategory' => 'string',
        'status' => 'string',
        'file' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
