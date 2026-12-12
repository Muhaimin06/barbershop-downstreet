<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $haircutCategory = ServiceCategory::updateOrCreate(
            ['slug' => 'haircut'],
            [
                'name' => 'HAIRCUT',
                'description' => 'Layanan potong rambut utama di Downstreet Barbershop (durasi terlama sekitar 30 menit).',
                'is_active' => true,
            ]
        );

        $additionalCategory = ServiceCategory::updateOrCreate(
            ['slug' => 'additional-services'],
            [
                'name' => 'ADDITIONAL SERVICES',
                'description' => 'Layanan tambahan seperti pewarnaan rambut dan pencucian rambut.',
                'is_active' => true,
            ]
        );

        $haircuts = [
            'Low Fade',
            'Mid Fade',
            'High Fade',
            'Taper Fade',
            'Comma Hair',
            'Fresh Crop',
            'Buzz Cut',
            'Brush Fade',
            'Mohawk',
            'Warrior Cut',
        ];

        foreach ($haircuts as $serviceName) {
            Service::updateOrCreate(
                [
                    'service_category_id' => $haircutCategory->id,
                    'name' => $serviceName,
                ],
                [
                    'description' => "Layanan {$serviceName} kategori Haircut.",
                    'price' => 0,
                    'duration_minutes' => 30,
                    'is_active' => true,
                ]
            );
        }

        $additionals = [
            'Hair Color',
            'Black Shampoo',
            'Regular Wash',
        ];

        foreach ($additionals as $serviceName) {
            Service::updateOrCreate(
                [
                    'service_category_id' => $additionalCategory->id,
                    'name' => $serviceName,
                ],
                [
                    'description' => "Layanan tambahan {$serviceName}.",
                    'price' => 0,
                    'duration_minutes' => 15,
                    'is_active' => true,
                ]
            );
        }
    }
}