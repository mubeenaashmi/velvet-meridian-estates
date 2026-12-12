<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Property;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Property::create([
            'title' => 'Skyline View Residence',
            'type' => 'Apartment',
            'location' => 'Downtown Dubai',
            'bedrooms' => 2,
            'price' => 2450000,
            'image' => 'property-1.jpg',
            'featured' => true,
        ]);

        Property::create([
            'title' => 'Palm Sunset Beach Villa',
            'type' => 'Villa',
            'location' => 'Palm Jumeirah',
            'bedrooms' => 5,
            'price' => 14500000,
            'image' => 'property-2.jpg',
            'featured' => true,
        ]);

        Property::create([
            'title' => 'Marina Horizon Penthouse',
            'type' => 'Penthouse',
            'location' => 'Dubai Marina',
            'bedrooms' => 4,
            'price' => 6800000,
            'image' => 'property-3.jpg',
            'featured' => true,
        ]);

        Property::create([
            'title' => 'Oasis Garden Townhouse',
            'type' => 'Townhouse',
            'location' => 'Arabian Ranches',
            'bedrooms' => 3,
            'price' => 3750000,
            'image' => 'property-4.jpg',
            'featured' => false,
        ]);

        Property::create([
            'title' => 'JBR Coastal Suite',
            'type' => 'Apartment',
            'location' => 'JBR',
            'bedrooms' => 2,
            'price' => 3100000,
            'image' => 'property-5.jpg',
            'featured' => false,
        ]);

        Property::create([
            'title' => 'Canal Edge Loft',
            'type' => 'Apartment',
            'location' => 'Business Bay',
            'bedrooms' => 1,
            'price' => 1650000,
            'image' => 'property-6.jpg',
            'featured' => false,
        ]);
    }
}
