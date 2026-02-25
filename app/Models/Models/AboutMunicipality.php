<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutMunicipality extends Model
{
    use HasFactory;

    protected $table = 'about_municipality';

    protected $fillable = [
        'description',
        'image',
        'motto',
        // 'mission',
        // 'vision',
        'municipality_gallery',
    ];

    protected $casts = [
        'municipality_gallery' => 'array',
    ];
}
