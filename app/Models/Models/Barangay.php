<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Barangay extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'contact_number',
        'email',
        'address',
        'population',
        'land_area',
        //'coordinates',
        'is_active',

        'map_embed',
        'image_path',
        'brgy_captain',
        'sk_chairman',
        'brgy_councilors',
        'sk_councilors',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'brgy_captain' => 'array',
        'sk_chairman' => 'array',
        'brgy_councilors' => 'array',
        'sk_councilors' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
