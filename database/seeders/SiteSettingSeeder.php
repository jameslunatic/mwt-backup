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
        ];

        foreach ($defaultSettings as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
