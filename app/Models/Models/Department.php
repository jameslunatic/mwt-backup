<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'logo', 'description', 'head_id', 'contact_email', 'contact_phone'
    ];

    public function officials(): HasMany
    {
        return $this->hasMany(Official::class);
    }

    public function head(): BelongsTo
    {
        return $this->belongsTo(Official::class, 'head_id');
    }
}
