<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\AboutHistory;

class AboutHistorySeeder extends Seeder
{
    public function run(): void
    {
        AboutHistory::create([
            'primary_image' => [
                'title' => 'A Legacy of Progress',
                'excerpt' => 'From agricultural roots to modern development',
                'image' => '/images/History-image1.webp',
            ],
            'early_beginnings' => [
                [
                    'time_period' => '1800s - 1900s',
                    'description' => 'Our municipality traces its origins back to the early 1800s when Spanish colonizers first established settlements in this fertile region of Camarines Sur. The area was initially inhabited by indigenous communities who lived harmoniously with the land, practicing sustainable agriculture and fishing.

                                    The name of our municipality is derived from the local term meaning "place of abundance," reflecting the rich natural resources and fertile soil that attracted early settlers. Spanish missionaries arrived in the mid-1800s, establishing the first church and introducing Christianity to the local population.',
                    'image' => '/images/History-image2.jpg',
                    'image_excerpt' => 'Early settlement in the 1800s',
                ],
            ],
            'historical_milestone' => [
                [
                    'year' => '1847',
                    'description' => 'The first permanent settlement was established by Spanish colonizers, marking the beginning of organized community life in the area.',
                ],
            ],
            'spanish_period' => [
                'time_period' => '1847 - 1898',
                'description' => 'During the Spanish colonial period, our municipality experienced significant transformation. The colonial government established a formal administrative structure, with appointed local officials overseeing governance and tax collection. The introduction of the encomienda system brought both opportunities and challenges to the local population.

                                Agriculture flourished during this period, with the introduction of new crops such as tobacco, sugarcane, and various vegetables. The Spanish also established trade routes that connected our municipality to larger commercial centers, facilitating economic growth and cultural exchange.

                                The construction of the first stone church in 1863 became a central landmark and gathering place for the community. This church, parts of which still stand today, represents the enduring faith and resilience of our people.',
                'image' => '/images/History-Image3.jpg',
                'image_excerpt' => 'The historic church built in 1863',
                'key_developments' => [
                    ['year' => '1850', 'description' => 'Establishment of formal local government'],
                    ['year' => '1863', 'description' => 'Construction of the first stone church'],
                    ['year' => '1875', 'description' => 'Introduction of public education'],
                    ['year' => '1880s', 'description' => 'Development of trade routes'],
                ],
                'cultural_impact' => 'The Spanish colonial period left an indelible mark on our municipality\'s culture. Many of our traditional festivals, architectural styles, and religious practices trace their origins to this era. The fusion of indigenous and Spanish cultures created a unique local identity that continues to define our community today.',
            ],
            'american_period' => [
                'time_period' => '1898 - 1946',
                'description' => 'The arrival of American colonial administration brought significant changes to our municipality. The Americans introduced a new educational system, establishing the first public schools and promoting English as the medium of instruction. This period saw rapid modernization and infrastructure development.

                                    Democratic governance was introduced, with the first elected municipal mayor taking office in 1902. The American period also brought improvements in healthcare, with the establishment of the first municipal health center in 1915.

                                    World War II brought tremendous challenges to our community. Despite the hardships of Japanese occupation from 1942-1945, the resilient spirit of our people shone through as they supported the resistance movement and helped liberate the Philippines.',
                'image' => '/images/History-image4.jpg',
                'image_excerpt' => 'First public school established in 1903',
                // 'key_developments' => ['development placeholder'],
                // 'cultural_impact' => 'Cultural impact placeholder',
            ],
            'post_independence' => [
                'time_period' => '1946 - 1980s',
                'description' => 'Following Philippine independence in 1946, our municipality embarked on a journey of reconstruction and development. The post-war years were marked by community solidarity and determination to rebuild what was lost during the war. Infrastructure projects, including roads, bridges, and public buildings, were prioritized to support economic recovery.

                                The 1960s and 1970s saw significant agricultural development with the introduction of modern farming techniques and the Green Revolution. Rice production increased dramatically, making our municipality one of the leading rice producers in the province. The establishment of cooperatives and farmers\' associations helped improve the livelihood of agricultural workers.',
                'highlights' => [
                    ['year' => '1952', 'feat' => 'Municipal Hall', 'excerpt' => 'Construction of the current municipal hall building'],
                    ['year' => '1965', 'feat' => 'Rural Electrification', 'excerpt' => 'First electric power lines installed in the poblacion'],
                    ['year' => '1978', 'feat' => 'Water System', 'excerpt' => 'First municipal water system established'],
                ],
            ],
            'modern_developments' => [
                'time_period' => '1990s - Present',
                'description' => 'The last three decades have witnessed unprecedented growth and modernization in our municipality. The implementation of the Local Government Code in 1991 granted greater autonomy to local governments, enabling more responsive and efficient public service delivery.

                                    Today, our municipality stands as a model of sustainable development, balancing economic progress with environmental conservation. We continue to honor our rich history while embracing innovation and technology to serve our constituents better.',
                'image' => '/images/Munispyo2.jpg',
                'image_excerpt' => 'Modern municipal complex',
                'highlights' => [
                    ['year' => '1995', 'feat' => 'Digital Infrastructure'],
                    ['year' => '2005', 'feat' => 'Healthcare Expansion'],
                    ['year' => '2015', 'feat' => 'Tourism Development'],
                    ['year' => '2020', 'feat' => 'Digital Governance']
                ],
            ],
            'heritage_traditions' => [
                'highlights' => [
                    ['image' => '/images/Cultural-image1.webp', 'title' => 'Annual Town Fiesta', 'description' => 'Celebrating our patron saint with colorful parades, traditional dances, and community festivities.'],
                    ['image' => '/images/Cultural-image2.webp', 'title' => 'Traditional Crafts', 'description' => 'Preserving ancestral skills in weaving, pottery, and woodcarving passed down through generations.'],
                    ['image' => '/images/Cultural-image3.webp', 'title' => 'Cultural Heritage', 'description' => 'Unique local dishes that reflect our multicultural history and abundant natural resources.'],
                ],
                'heritage_description' => 'Our municipality takes pride in preserving and promoting our cultural heritage. Through community programs, cultural education, and heritage conservation efforts, we ensure that future generations will continue to appreciate and celebrate our rich traditions and customs.',
            ],
            'historical_timeline' => [
                [
                    ['year' => '1847', 'event' => 'Spanish Settlement Established'],
                    ['year' => '1863', 'event' => 'First Stone Church Built'],
                    ['year' => '1902', 'event' => 'First Elected Mayor'],
                    ['year' => '1946', 'event' => 'Philippine Independence'],
                    ['year' => '1991', 'event' => 'Local Government Code'],
                    ['year' => '2025', 'event' => 'Digital Transformation Era'],
                ],
            ],
        ]);
    }
}
