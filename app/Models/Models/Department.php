<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'acronym', 'description', 'contact_email', 'contact_phone', 'logo', 'status'
    ];

    public function officials(): HasMany
    {
        return $this->hasMany(Official::class);
    }
}
