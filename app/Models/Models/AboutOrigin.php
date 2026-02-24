<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutOrigin extends Model
{
    use HasFactory;

    protected $table = 'about_origin';

    protected $fillable = [
        'primary_image',
        'origins',
        'historical_foundation',
        'patron_saint',
        'religious_info',
        'traditions_customs',
        'modern_celebrations',
        'fiesta_gallery',
    ];

    protected $casts = [
        'primary_image' => 'array',
        'origins' => 'array',
        'historical_foundation' => 'array',
        'patron_saint' => 'array',
        'religious_info' => 'array',
        'traditions_customs' => 'array',
        'modern_celebrations' => 'array',
        'fiesta_gallery' => 'array',
    ];
}
