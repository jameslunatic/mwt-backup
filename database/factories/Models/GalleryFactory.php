<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class GalleryFactory extends Factory
{
    /**
     * List of local image files to use for gallery items
     * These should be in the public/images directory
     */
    protected $galleryImages = [
        'Gallery-image1.jpg',
        'Gallery-image2.jpg',
        'Gallery-image3.jpg',
        'Gallery-image4.jpg',
        'Gallery-image5.jpg',
        'Gallery-image6.jpg',
        'Cultural-image1.webp',
        'Cultural-image2.jpg',
        'Cultural-image3.jpg',
        'Cultural-image4.jpg',
        'History-image1.webp',
        'History-image2.jpg',
        'History-Image3.jpg',
        'History-image4.jpg',
        'Natural-Image1.jpg',
        'Natural-Image2.jpg',
        'Natural-Image-3.webp',
        'Natural-Image4.jpg',
        'Natural-Image-5.jpg',
        'Natural-Image-6.jpg',
        'Religious-image1.webp',
        'Religious-image2.jpg',
        'Religious-image3.jpg',
        'Religious-image4.jpg',
        'Religious-image5.jpg',
        'Religious-image6.webp',
    ];

    public function definition(): array
    {
        $title = fake()->sentence(4);
        
        // Select random images for the gallery item
        $mainImage = '/images/' . $this->faker->randomElement($this->galleryImages);
        
        // Generate 0-4 additional random images
        $additionalImages = [];
        $numAdditional = $this->faker->numberBetween(0, 4);
        $availableImages = array_diff($this->galleryImages, [$mainImage]);
        
        if (count($availableImages) > 0) {
            $additionalImages = $this->faker->randomElements(
                array_map(fn($img) => '/images/' . $img, $availableImages),
                min($numAdditional, count($availableImages))
            );
        }

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 10000),
            'description' => fake()->paragraph(2),
            'image' => $mainImage,
            'images' => !empty($additionalImages) ? $additionalImages : null,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'album_id' => null, // Will be set by the seeder
        ];
    }
}
