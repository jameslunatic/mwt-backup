<?php

namespace Database\Seeders;

use App\Models\Barangay;
use Illuminate\Database\Seeder;

class BarangaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangays = [
            [
                'name' => 'Anayan',
                'description' => 'Barangay Anayan is known for its agricultural productivity and friendly community.',
                'captain' => 'Juan Dela Cruz',
                'contact_number' => '09123456789',
                'email' => 'anayan.barangay@example.com',
                'address' => 'Anayan, Municipality',
                'population' => 2500,
                'land_area' => '150 hectares',
                'coordinates' => '13.1234, 123.4567',
                'is_active' => true,
            ],
            [
                'name' => 'Binanwaanan',
                'description' => 'Barangay Binanwaanan is a coastal barangay with beautiful beaches and fishing industry.',
                'captain' => 'Maria Santos',
                'contact_number' => '09876543210',
                'email' => 'binanwaanan.barangay@example.com',
                'address' => 'Binanwaanan, Municipality',
                'population' => 3200,
                'land_area' => '200 hectares',
                'coordinates' => '13.2345, 123.5678',
                'is_active' => true,
            ],
            [
                'name' => 'Binongbong',
                'description' => 'Barangay Binongbong is known for its mountainous terrain and eco-tourism spots.',
                'captain' => 'Pedro Reyes',
                'contact_number' => '09112233445',
                'email' => 'binongbong.barangay@example.com',
                'address' => 'Binongbong, Municipality',
                'population' => 1800,
                'land_area' => '300 hectares',
                'coordinates' => '13.3456, 123.6789',
                'is_active' => true,
            ],
            [
                'name' => 'Cadlan',
                'description' => 'Barangay Cadlan is a progressive barangay with growing commercial establishments.',
                'captain' => 'Ana Rodriguez',
                'contact_number' => '09998877665',
                'email' => 'cadlan.barangay@example.com',
                'address' => 'Cadlan, Municipality',
                'population' => 4100,
                'land_area' => '180 hectares',
                'coordinates' => '13.4567, 123.7890',
                'is_active' => true,
            ],
            [
                'name' => 'Caroyroyan',
                'description' => 'Barangay Caroyroyan is known for its cultural heritage and traditional crafts.',
                'captain' => 'Carlos Mendoza',
                'contact_number' => '09556677889',
                'email' => 'caroyroyan.barangay@example.com',
                'address' => 'Caroyroyan, Municipality',
                'population' => 2900,
                'land_area' => '220 hectares',
                'coordinates' => '13.5678, 123.8901',
                'is_active' => true,
            ],
            [
                'name' => 'San Isidro',
                'description' => 'Barangay San Isidro is primarily agricultural with fertile lands and farming community.',
                'captain' => 'Elena Garcia',
                'contact_number' => '09445566778',
                'email' => 'sanisidro.barangay@example.com',
                'address' => 'San Isidro, Municipality',
                'population' => 3500,
                'land_area' => '250 hectares',
                'coordinates' => '13.6789, 123.9012',
                'is_active' => true,
            ],
            [
                'name' => 'San Roque',
                'description' => 'Barangay San Roque is a residential area with good infrastructure and amenities.',
                'captain' => 'Ramon Torres',
                'contact_number' => '09334455667',
                'email' => 'sanroque.barangay@example.com',
                'address' => 'San Roque, Municipality',
                'population' => 3800,
                'land_area' => '190 hectares',
                'coordinates' => '13.7890, 123.0123',
                'is_active' => true,
            ],
            [
                'name' => 'Santa Cruz',
                'description' => 'Barangay Santa Cruz is known for its religious significance and community activities.',
                'captain' => 'Luz Flores',
                'contact_number' => '09223344556',
                'email' => 'santacruz.barangay@example.com',
                'address' => 'Santa Cruz, Municipality',
                'population' => 2700,
                'land_area' => '160 hectares',
                'coordinates' => '13.8901, 123.1234',
                'is_active' => true,
            ],
        ];

        foreach ($barangays as $barangay) {
            Barangay::create($barangay);
        }
    }
}
