<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'body', 'published_at', 'status'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'status' => 'string',
    ];
}
