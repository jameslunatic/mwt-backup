<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'category',
        'slug',
        'status',
        'description',
        'file',
        'published_at',
    ];

    protected $casts = [
        'category' => 'string',
        'status' => 'string',
    ];

    // Generate Title from category, order_number, and published_at's year
    protected function title(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                // Get the category string, format order number with leading zeros (e.g., 01)
                $category = ucwords($attributes['category']);
                $orderNumber = str_pad($attributes['order_number'], 2, '0', STR_PAD_LEFT);
                $year = $this->published_at->format('Y');

                return "{$category} Order No. {$orderNumber}, Series of {$year}";
            },
        );
    }

    // Generate slug from category, order_number, and published_at's year
    protected function shortSlug(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                // Get the shortened category prefix (e.g., 'ao')
                $categoryPrefix = strtolower(substr($attributes['category'], 0, 1) . 'o');
                $orderNumber = str_pad($attributes['order_number'], 3, '0', STR_PAD_LEFT);
                $year = $this->published_at->format('Y');

                return "{$categoryPrefix}-{$orderNumber}-{$year}";
            },
        );
    }
}
