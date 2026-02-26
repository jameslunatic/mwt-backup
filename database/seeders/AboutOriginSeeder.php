<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\AboutOrigin;

class AboutOriginSeeder extends Seeder
{
    public function run(): void
    {
        AboutOrigin::create([
            'primary_image' => [
                'title' => 'A Celebration of Faith and Community',
                'excerpt' => 'Centuries of tradition brought to life',
                'image' => '/images/Cultural-image1.webp',
            ],
            'origins' => [
                [
                    'time_period_name' => 'Spanish Colonial Origins',
                    'year_span' => '1600s - 1800s',
                    'image' => '/images/Cultural-image1.webp',
                    'image_excerpt' => 'Excerpt placeholder',
                    'description' => 'Our fiesta tradition traces its roots back to the Spanish colonial period when Catholic missionaries introduced the concept of patron saint celebrations to our indigenous community. The Spanish colonizers brought with them the tradition of honoring patron saints through elaborate festivities that combined religious devotion with community celebration.

                                        The first recorded fiesta in our municipality took place in 1672, when Spanish missionaries established our patron saint and organized the inaugural celebration. This marked the beginning of a tradition that would evolve and flourish for over three centuries, becoming the cornerstone of our community\'s cultural identity.',
                ],
            ],
            'historical_foundation' => [
                [
                    'year' => '1672',
                    'description' => 'The first official fiesta celebration was held in honor of our patron saint, establishing a tradition that would unite our community for generations to come.',
                ],
            ],
            'patron_saint' => [
                'description' => 'At the heart of our fiesta celebration is the veneration of our patron saint, whose intercession and protection have been sought by our community for centuries. The choice of our patron saint was not arbitrary but deeply meaningful, reflecting the spiritual needs and aspirations of our early settlers and indigenous population.

                                    The annual fiesta serves as both a religious observance and a cultural celebration, honoring our patron saint through novenas, processions, and special masses. These religious activities form the spiritual foundation of our celebration, reminding us of our faith and the divine protection that watches over our community.

                                    Over the centuries, countless miracles and answered prayers have been attributed to our patron saint\'s intercession, strengthening the faith of our people and reinforcing the significance of our annual celebration.',
                'image' => '/images/Cultural-image2.jpg',
                'image_excerpt' => 'Annual procession honoring our patron saint',
            ],
            'religious_info' => [
                'religious_observances' => [
                    'Nine-day novena leading to the feast day',
                    'Solemn high mass on the feast day',
                    'Grand procession through the town',
                    'Special prayers and thanksgiving ceremonies',
                ],
                'spiritual_significance' => 'Our fiesta represents more than just a celebration—it is a profound expression of our community\'s faith, unity, and gratitude. Through this annual observance, we renew our spiritual bonds and strengthen the ties that bind our community together.',
            ],
            'traditions_customs' => [
                'description' => 'Our fiesta celebration is a beautiful tapestry woven from indigenous customs, Spanish colonial influences, and modern Filipino traditions. This unique blend creates a celebration that is distinctly ours, reflecting the multicultural heritage that defines our community\'s identity.

                                    Traditional dances, music, and performances play a central role in our fiesta, with each element carrying deep cultural significance. These artistic expressions serve as living repositories of our history, passing down stories, values, and traditions from one generation to the next.',
                'image' => '/images/Cultural-image3.jpg',
                'image_excerpt' => 'Community preparing traditional fiesta delicacies',
            ],
            'modern_celebrations' => [
                'description' => 'While preserving our ancient traditions, our fiesta has evolved to embrace modern elements that enhance the celebration while maintaining its spiritual and cultural essence. Today\'s fiesta combines time-honored customs with contemporary activities that appeal to all generations.',
                'community_involvement' => 'Our annual fiesta serves as the great unifier of our community, bringing together people of all ages, backgrounds, and walks of life in a shared celebration of faith, culture, and heritage. It is during this time that our community spirit shines brightest.',
            ],
            'fiesta_gallery' => [
                [
                    'title' => 'Traditional Dance Performance',
                    'image' => '/images/Cultural-image1.webp',
                    'image_excerpt' => 'Colorful traditional dances performed during the annual fiesta celebration',
                    'category' => 'Cultural',
                ],
                [
                    'title' => 'Religious Procession',
                    'image' => '/images/Cultural-image2.jpg',
                    'image_excerpt' => 'Solemn procession honoring our patron saint through the streets',
                    'category' => 'Religious',
                ],
                [
                    'title' => 'Community Feast',
                    'image' => '/images/Cultural-image3.jpg',
                    'image_excerpt' => 'Traditional community feast bringing families and neighbors together',
                    'category' => 'Celebration',
                ],
                [
                    'title' => 'Plaza Celebration',
                    'image' => '/images/plaza.webp',
                    'image_excerpt' => 'Grand celebration at the town plaza with music and festivities',
                    'category' => 'Celebration',
                ],
            ],
        ]);
    }
}
