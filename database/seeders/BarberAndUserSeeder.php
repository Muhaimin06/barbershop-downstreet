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

        User::updateOrCreate(
            ['email' => 'owner@downstreet.local'],
            [
                'role_id' => $ownerRole->id,
                'name' => 'Owner Downstreet',
                'username' => 'owner',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );

        $barbers = [
            ['code' => 'KPS-001', 'name' => 'Santus', 'username' => 'santus', 'email' => 'santus@downstreet.local'],
            ['code' => 'KPS-002', 'name' => 'Ucok',   'username' => 'ucok',   'email' => 'ucok@downstreet.local'],
            ['code' => 'KPS-003', 'name' => 'Andi',   'username' => 'andi',   'email' => 'andi@downstreet.local'],
            ['code' => 'KPS-004', 'name' => 'Edral',  'username' => 'edral',  'email' => 'edral@downstreet.local'],
            ['code' => 'KPS-005', 'name' => 'Polce',  'username' => 'polce',  'email' => 'polce@downstreet.local'],
        ];

        foreach ($barbers as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'role_id' => $kapsterRole->id,
                    'name' => $item['name'],
                    'username' => $item['username'],
                    'password' => Hash::make('password123'),
                    'is_active' => true,
                ]
            );

            Barber::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'barber_code' => $item['code'],
                    'full_name' => $item['name'],
                    'joined_date' => '2024-01-01',
                    'is_active' => true,
                ]
            );
        }
    }
}