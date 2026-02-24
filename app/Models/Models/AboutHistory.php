<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutHistory extends Model
{
    use HasFactory;

    protected $table = 'about_history';

    protected $fillable = [
        'primary_image',
        'early_beginnings',
        'historical_milestone',
        'spanish_period',
        'american_period',
        'post_independence',
        'modern_developments',
        'heritage_traditions',
        'historical_timeline',
    ];

    protected $casts = [
        'primary_image' => 'array',
        'early_beginnings' => 'array',
        'historical_milestone' => 'array',
        'spanish_period' => 'array',
        'american_period' => 'array',
        'post_independence' => 'array',
        'modern_developments' => 'array',
        'heritage_traditions' => 'array',
        'historical_timeline' => 'array',
    ];
}
