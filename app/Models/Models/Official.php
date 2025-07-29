<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Official extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'position', 'department_id', 'photo', 'bio', 'order'
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
