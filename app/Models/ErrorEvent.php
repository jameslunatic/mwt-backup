<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErrorEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'fingerprint',
        'exception',
        'message',
        'file',
        'line',
        'url',
        'method',
        'payload',
        'user',
        'response_time_ms',
        'status',
    ];

    protected $casts = [
        'payload' => 'array',
        'user' => 'array',
        'response_time_ms' => 'decimal:2',
    ];
}
