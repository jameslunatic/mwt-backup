<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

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
        'file' => 'array',
        'published_at' => 'datetime',
    ];

    // Generate Title from category, order_number, and published_at's year
    protected function title(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                // Check for required attributes
                if (empty($attributes['category']) || empty($attributes['order_number']) || empty($attributes['published_at'])) {
                    return 'N/A';
                }

                $category = ucwords($attributes['category']);
                $orderNumber = str_pad($attributes['order_number'], 2, '0', STR_PAD_LEFT);

                try {
                    $publishedAt = Carbon::parse($attributes['published_at']);
                    $year = $publishedAt->format('Y');
                } catch (\Exception $e) {
                    $year = 'YYYY'; // Fallback
                }

                // User's required format (removed "Series of")
                return "{$category} Order No. {$orderNumber}, Series of {$year}";
            },
        );
    }

    protected $appends = ['title', 'formatted_title'];

    protected function formattedTitle(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                // Check for required attributes and handle potential nulls
                if (empty($attributes['order_number']) || empty($attributes['published_at'])) {
                    return 'N/A';
                }

                $categoryPrefix = '';
                // Determine prefix based on category
                if ($attributes['category'] === 'administrative') {
                    $categoryPrefix = 'AO';
                } elseif ($attributes['category'] === 'executive') {
                    $categoryPrefix = 'EO';
                }

                // Get the publication year. The column is a datetime.
                $year = Carbon::parse($attributes['published_at'])->format('Y');

                // Format the order number to be three digits (e.g., 1 -> 001)
                $orderNumber = str_pad($attributes['order_number'], 3, '0', STR_PAD_LEFT);

                return "{$categoryPrefix} No. {$year}-{$orderNumber}";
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
