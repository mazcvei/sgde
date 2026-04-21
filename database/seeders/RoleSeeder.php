<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['Administrador', 'Empleado'];

        foreach ($roles as $role) {
            \App\Models\Role::updateOrCreate(
                ['name' => $role], 
                ['name' => $role]
            );
        }
    }
}
