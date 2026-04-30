<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin'], [
            'description' => 'Administrador',
        ]);

        Role::firstOrCreate(['name' => 'customer'], [
            'description' => 'Cliente',
        ]);

        Role::firstOrCreate(['name' => 'staff'], [
            'description' => 'Personal interno',
        ]);
    }
}
