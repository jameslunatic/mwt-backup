<?php

namespace App\Models\Models;

use App\Models\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Official extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'position',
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
}
