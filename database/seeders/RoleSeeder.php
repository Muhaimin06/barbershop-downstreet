<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'owner', 'label' => 'Owner', 'permissions' => ['*']],
            ['name' => 'kapster', 'label' => 'Kapster', 'permissions' => ['transactions.create', 'transactions.view_own']],
            ['name' => 'admin', 'label' => 'Admin', 'permissions' => ['dashboard.view', 'transactions.create', 'transactions.view_all', 'customers.view', 'services.view']],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }
    }
}