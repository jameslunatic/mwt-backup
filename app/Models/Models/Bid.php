<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'file', 'status', 'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'status' => 'string',
    ];
}
