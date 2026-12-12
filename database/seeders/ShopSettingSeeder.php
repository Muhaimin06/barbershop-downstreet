<?php

namespace Database\Seeders;

use App\Models\ShopSetting;
use Illuminate\Database\Seeder;

class ShopSettingSeeder extends Seeder
{
    public function run(): void
    {
        ShopSetting::updateOrCreate(
            ['id' => 1],
            [
                'shop_name' => 'Downstreet Barbershop',
                'address' => 'Jalan Ahmad Yani (Jalan Bawah), Kelurahan Tetandara, Kecamatan Ende Selatan, Kabupaten Ende',
                'phone' => null,
                'open_year' => 2024,
                'operating_hours' => '09.00–21.00 WITA',
                'shift_1_hours' => 'Pagi – 17.00 WITA',
                'shift_2_hours' => '14.00 – 21.00 WITA',
                'operational_notes' => 'Sabtu & Minggu semua kapster dapat bekerja pagi–malam. Ramai ~19 pelanggan/kapster/hari, sepi ~5–6 orang. Durasi potong terlama ~30 menit.',
                'transaction_prefix' => 'TRX',
                'allow_discount' => true,
            ]
        );
    }
}