<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BarberAndUserSeeder extends Seeder
{
    public function run(): void
    {
        $ownerRole = Role::where('name', 'owner')->firstOrFail();
        $kapsterRole = Role::where('name', 'kapster')->firstOrFail();

        // AKUN OWNER
        User::updateOrCreate(
            ['username' => 'owner'],
            [
                'role_id' => $ownerRole->id,
                'name' => 'Owner Downstreet',
                'email' => 'owner@downstreet.local',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );

        // DATA LIMA KAPSTER
        $barbers = [
            ['code' => 'KPS-001', 'name' => 'Santus', 'username' => 'santus'],
            ['code' => 'KPS-002', 'name' => 'Ucok', 'username' => 'ucok'],
            ['code' => 'KPS-003', 'name' => 'Andi', 'username' => 'andi'],
            ['code' => 'KPS-004', 'name' => 'Edral', 'username' => 'edral'],
            ['code' => 'KPS-005', 'name' => 'Polce', 'username' => 'polce'],
        ];

        foreach ($barbers as $item) {
            $user = User::updateOrCreate(
                ['username' => $item['username']],
                [
                    'role_id' => $kapsterRole->id,
                    'name' => $item['name'],
                    'email' => $item['username'] . '@downstreet.local',
                    'password' => Hash::make('password123'),
                    'is_active' => true,
                ]
            );

            Barber::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'barber_code' => $item['code'],
                    'full_name' => $item['name'],
                    'is_active' => true,
                ]
            );
        }
    }
}
