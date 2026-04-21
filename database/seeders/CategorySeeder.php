<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Contratos',
                'description' => 'Documentos legales y acuerdos contractuales',
            ],
            [
                'name' => 'Facturas',
                'description' => 'Facturas emitidas y recibidas',
            ],
            [
                'name' => 'Informes',
                'description' => 'Informes técnicos, financieros o de gestión',
            ],
            [
                'name' => 'Recursos Humanos',
                'description' => 'Documentación de empleados y RRHH',
            ],
            [
                'name' => 'Legal',
                'description' => 'Documentación jurídica y normativa',
            ],
            [
                'name' => 'Proyectos',
                'description' => 'Documentos relacionados con proyectos',
            ],
            [
                'name' => 'Otros',
                'description' => 'Documentos varios no clasificados',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']], 
                [
                 'description' => $category['description'],
                 'name' => $category['name']
                 ] 
            );
        }
    }
}
