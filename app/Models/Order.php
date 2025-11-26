<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'status',
        'description',
        'file',
        'published_at',
    ];

    protected $casts = [
        'category' => 'string',
        'status' => 'string',
    ];
}
