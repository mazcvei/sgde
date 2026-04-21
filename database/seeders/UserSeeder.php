<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'Admin',
            'lastname' => 'lastname',
            'dni' => '12345678A',
            'email' => 'admin@sgdb.com',
            'password' => Hash::make('password'),
            'role_id' => Role::where('name', 'Administrador')->first()->id, // Asignar el rol de administrador
        ]);

        \App\Models\User::factory()->create([
            'name' => 'User',
            'lastname' => 'employee',
            'dni' => '12345679A',
            'email' => 'employee1@sgdb.com',
            'password' => Hash::make('password'),
            'role_id' => Role::where('name', 'Empleado')->first()->id,
        ]);

         \App\Models\User::factory()->create([
            'name' => 'User',
            'lastname' => 'employee',
            'dni' => '12345639A',
            'email' => 'employee2@sgdb.com',
            'password' => Hash::make('password'),
            'role_id' => Role::where('name', 'Empleado')->first()->id,
        ]);
    }
}
