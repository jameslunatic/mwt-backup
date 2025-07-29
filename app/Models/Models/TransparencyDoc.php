<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransparencyDoc extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'file', 'category', 'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
