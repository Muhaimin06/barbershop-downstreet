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
                'description' => 'Pilihan model potongan rambut. Model dicatat sebagai keterangan dan tidak dikenakan biaya terpisah.',
                'is_active' => true,
            ]
        );

        $additionalCategory = ServiceCategory::updateOrCreate(
            ['slug' => 'additional-services'],
            [
                'name' => 'ADDITIONAL SERVICES',
                'description' => 'Layanan resmi Barbershop Downstreet.',
                'is_active' => true,
            ]
        );

        // Daftar model potongan rambut.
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
                    'description' => "Pilihan model {$serviceName}. Harga mengikuti layanan yang dipilih.",
                    'price' => 0,
                    'duration_minutes' => 30,
                    'is_active' => true,
                ]
            );
        }

        // Nonaktifkan layanan lama tanpa menghapus data.
        Service::where('service_category_id', $additionalCategory->id)
            ->whereIn('name', [
                'Hair Color',
                'Black Shampoo',
                'Regular Wash',
            ])
            ->update(['is_active' => false]);

        // Harga terbaru berdasarkan informasi pemilik.
        $packages = [
            [
                'name' => 'Gunting',
                'description' => 'Layanan gunting rambut.',
                'price' => 25000,
                'duration_minutes' => 30,
            ],
            [
                'name' => 'Cuci Shampo + Gunting',
                'description' => 'Paket cuci shampo dan gunting rambut.',
                'price' => 35000,
                'duration_minutes' => 30,
            ],
            [
                'name' => 'Warna Hitam (Uban) + Gunting',
                'description' => 'Paket pewarna hitam untuk uban dan gunting rambut.',
                'price' => 50000,
                'duration_minutes' => 30,
            ],
            [
                'name' => 'Warna Rambut / Bleaching',
                'description' => 'Layanan pewarnaan rambut atau bleaching.',
                'price' => 150000,
                'duration_minutes' => 30,
            ],
        ];

        foreach ($packages as $package) {
            Service::updateOrCreate(
                [
                    'service_category_id' => $additionalCategory->id,
                    'name' => $package['name'],
                ],
                [
                    'description' => $package['description'],
                    'price' => $package['price'],
                    'duration_minutes' => $package['duration_minutes'],
                    'is_active' => true,
                ]
            );
        }
    }
}
