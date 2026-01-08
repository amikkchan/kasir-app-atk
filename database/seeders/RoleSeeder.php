<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(['id' => 1], ['name' => 'admin', 'label' => 'Kasir']);
        Role::updateOrCreate(['id' => 2], ['name' => 'user', 'label' => 'Pembeli']);
    }
}
