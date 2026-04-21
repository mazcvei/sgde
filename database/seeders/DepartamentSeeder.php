<?php

namespace Database\Seeders;

use App\Models\Departament;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartamentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $departments = [
            ['name' => 'Recursos Humanos', 'description' => 'Gestión de personal y contrataciones'],
            ['name' => 'Finanzas', 'description' => 'Control financiero y contabilidad'],
            ['name' => 'Marketing', 'description' => 'Publicidad y promoción'],
            ['name' => 'Ventas', 'description' => 'Gestión de clientes y ventas'],
            ['name' => 'IT', 'description' => 'Soporte técnico y desarrollo'],
            ['name' => 'Operaciones', 'description' => 'Gestión de procesos internos'],
        ];

        foreach ($departments as $dept) {
            Departament::updateOrCreate(
                ['name' => $dept['name']], // clave única
                ['description' => $dept['description']]
            );
        }
    }
}
