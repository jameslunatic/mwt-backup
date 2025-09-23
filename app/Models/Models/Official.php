<?php

namespace App\Models\Models;

use App\Models\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Official extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'position',
        'official_type',
        'department_id',
        'start_of_term',
        'end_of_term',
        'status',
        'photo',
        'bio',
    ];

    protected $casts = [
        'start_of_term' => 'date',
        'end_of_term' => 'date',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
