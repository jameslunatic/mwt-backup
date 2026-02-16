<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        //Page::factory(10)->create();

        Page::factory()->create([
            'logo' => 'placeholder_logo.png',
            'title' => 'Department Interior and Local Government (DILG) Operation Office',
            'slug' => 'NGA-office-of-the-mayor',
            'tagline' => 'Leading with Vision and Compassion',
            'description' => 'DILG operates through the Municipal Local Government Operations Office (MLGOO). This office acts as the local arm of the DILG, directly supporting the municipal government to strengthen local governance, ensure compliance with national policies, and promote participatory, accountable, and effective public administration.

                The MLGOO is headed by the Municipal Local Government Operations Officer, who coordinates and monitors the implementation of DILG programs, projects, and policies within the municipality.

                The Department’s vision is to produce “Filipino learners who are holistically developed, equipped with 21st-century skills, and imbued with values enabling them to contribute meaningfully to nation-building.” Guided by its mission and core values of Maka-Diyos, Maka-Tao, Makakalikasan, at Makabansa, DepEd plays a central role in shaping the country’s future through education.',
            'mission' => 'To deliver credible, transparent, and accessible elections through the effective and efficient implementation of electoral laws and the use of appropriate technology, ensuring the sovereign will of the Filipino people is expressed through the ballot.',
            'vision' => 'To be the leading electoral management body in Asia, recognized for excellence in democratic governance and electoral integrity, contributing to the strengthening of democracy in the Philippines.',
            'services_offered' => [
                [
                    'icon' => '/icons/scales.png',
                    'service_name' => 'Community Outreach',
                    'description' => 'Engaging with residents to understand their needs and concerns.'
                ],
                [
                    'icon' => '/icons/clock.png',
                    'service_name' => 'Policy Development',
                    'description' => 'Formulating policies that promote sustainable growth and social welfare.'
                ],
                [
                    'icon' => '/icons/public_safety.png',
                    'service_name' => 'Public Safety Initiatives',
                    'description' => 'Implementing programs to enhance the safety and security of our community.'
                ]
            ],
            'organization' => [
                [
                    'name' => 'John Doe',
                    'position' => 'Mayor'
                ],
                [
                    'name' => 'Jane Smith',
                    'position' => 'Chief of Staff'
                ]
            ],
            'published_at' => now(),
            'status' => 'published',
        ]);
    }
}
