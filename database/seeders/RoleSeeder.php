<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'owner',
                'label' => 'Owner / Admin',
                'permissions' => ['*'],
            ],
            [
                'name' => 'kapster',
                'label' => 'Kapster',
                'permissions' => [
                    'transactions.create',
                    'transactions.view_own',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }
    }
}