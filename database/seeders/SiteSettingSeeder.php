<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaultSettings = [
            'site_title' => '[Site Title] Municipality of Camarines Sur',
            'site_description' => '[Site Desc, Site Desc, Site Desc, Site Desc] Official website of the Municipality of Camarines Sur. We are committed to providing efficient and transparent public service to our constituents.',
            'site_keywords' => 'municipality, camarines sur, lgu, government, local government',
            'logo' => '/images/logo.png',
            'contact_email' => 'info@municipality.gov.ph',
            'contact_phone' => '+63 123 456 7890',
            'contact_address' => 'Cadlan, Pili, Camarines Sur, Philippines',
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
            'banner_slide_1_title' => '[Slide 1] Welcome to Camarines Sur',
            'banner_slide_1_subtitle' => 'SUB Discover the beauty of our province',
            'banner_slide_2_title' => '[Slide 2] Progressive Development',
            'banner_slide_2_subtitle' => 'SUB Building a better future for our community',
            'banner_slide_3_title' => '[Slide 3] Rich Culture & Heritage',
            'banner_slide_3_subtitle' => 'SUB Experience our local traditions and history',
            // Masthead content
            'agency_name' => '[Agency Name] Municipality of Camarines Sur ',
            'agency_tagline' => '[Agency Tagline] Province of Camarines Sur',
            // Content area
            'mission' => '[Mission] To provide excellent public service and promote sustainable development for a progressive and resilient community, ensuring the welfare and prosperity of all our constituents.',
            'vision' => '[Vision] A model municipality known for good governance, economic prosperity, environmental sustainability, and inclusive growth that uplifts the quality of life for all residents.',
        ];

        foreach ($defaultSettings as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
