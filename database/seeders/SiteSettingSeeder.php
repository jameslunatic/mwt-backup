<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaultSettings = [
            'site_title' => 'Municipality of Camarines Sur',
            'site_title_small' => 'Municipality of Camarines Sur',
            'site_description' => 'Official website of the Municipality of Camarines Sur. We are committed to providing efficient and transparent public service to our constituents.',
            'site_keywords' => 'municipality, camarines sur, lgu, government, local government',
            'logo' => '/images/logo.png',
            'contact_email' => 'info@municipality.gov.ph',
            'contact_phone' => '+63 123 456 7890',
            'contact_address' => 'Municipal Hall, Main Street, Camarines Sur, Philippines',
            'social_facebook' => 'https://facebook.com/municipality',
            'social_twitter' => 'https://twitter.com/municipality',
            'social_instagram' => 'https://instagram.com/municipality',
            'og_image' => '/images/og-image.jpg',
            'footer_text' => '© 2024 Municipality of Camarines Sur. All rights reserved.',
            // Banner images
            'banner_image_1' => '/images/Munispyo2.jpg',
            'banner_image_2' => '/images/Museum.jpg',
            'banner_image_3' => '/images/dagat.jpg',
            // Banner content
            'banner_slide_1_title' => 'Welcome to Camarines Sur',
            'banner_slide_1_subtitle' => 'Discover the beauty of our province',
            'banner_slide_2_title' => 'Progressive Development',
            'banner_slide_2_subtitle' => 'Building a better future for our community',
            'banner_slide_3_title' => 'Rich Culture & Heritage',
            'banner_slide_3_subtitle' => 'Experience our local traditions and history',
            // Masthead content
            'agency_name' => 'Municipality of Camarines Sur',
            'agency_tagline' => 'Province of Camarines Sur',
            // Content area
            'content_area_title' => 'Latest News & Updates',
            'content_area_subtitle' => 'Stay informed with the latest news and announcements from our municipality.',
        ];

        foreach ($defaultSettings as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
