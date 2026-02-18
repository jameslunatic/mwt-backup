<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'title',
        'display_title',
        'slug',
        'tagline',
        'description',
        'mission',
        'vision',
        'services_offered', //icon, service name, description
        'organization', //name, position
        'published_at',
        'status'
    ];

    protected $casts = [
        'services_offered' => 'array',
        'organization' => 'array',
        'published_at' => 'datetime',
        'status' => 'string',
    ];
}
