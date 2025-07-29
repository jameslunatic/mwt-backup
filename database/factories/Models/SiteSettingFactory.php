<?php

namespace Database\Factories\Models;

use Illuminate\Database\Eloquent\Factories\Factory;

class SiteSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'site_title' => fake()->company() . ' Municipality',
            'logo' => fake()->imageUrl(200, 60, 'logo'),
            'contact' => fake()->phoneNumber(),
            'links' => json_encode([
                'facebook' => fake()->url(),
                'twitter' => fake()->url(),
                'email' => fake()->companyEmail(),
            ]),
        ];
    }
}
