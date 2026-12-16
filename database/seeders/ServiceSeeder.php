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
                'description' => 'Model potongan rambut di Downstreet Barbershop (tidak dikenakan biaya terpisah / 0).',
                'is_active' => true,
            ]
        );

        $paidCategory = ServiceCategory::updateOrCreate(
            ['slug' => 'paid-services'],
            [
                'name' => 'LAYANAN BERBAYAR',
                'description' => 'Layanan barbershop yang dikenakan tarif sesuai ketentuan toko.',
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
                    'description' => "Model potongan {$serviceName}.",
                    'price' => 0,
                    'duration_minutes' => 30,
                    'is_active' => true,
                ]
            );
        }

        // Sesuaikan 5 nama & harga layanan berbayar ini dengan tarif resmi di barbershop
        $paidServices = [
            ['name' => 'Cuci Shampoo + Gunting', 'price' => 35000, 'duration' => 30],
            ['name' => 'Hair Color', 'price' => 50000, 'duration' => 45],
            ['name' => 'Black Shampoo', 'price' => 20000, 'duration' => 15],
            ['name' => 'Regular Wash', 'price' => 15000, 'duration' => 15],
            ['name' => 'Hair Styling / Pomade', 'price' => 15000, 'duration' => 15],
        ];

        foreach ($paidServices as $svc) {
            Service::updateOrCreate(
                [
                    'service_category_id' => $paidCategory->id,
                    'name' => $svc['name'],
                ],
                [
                    'description' => "Layanan berbayar {$svc['name']}.",
                    'price' => $svc['price'],
                    'duration_minutes' => $svc['duration'],
                    'is_active' => true,
                ]
            );
        }
    }
}