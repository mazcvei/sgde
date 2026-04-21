<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $categories_id = \App\Models\Category::pluck('id')->toArray();
        $user_ids = [2, 3];

        foreach(range(1, 100) as $index){

            // Mes aleatorio (1-12)
            $month = rand(1, 12);

            // Día válido dentro del mes
            $day = rand(1, Carbon::create(null, $month)->daysInMonth);

            // Fecha aleatoria dentro del año actual
            $date = Carbon::create(now()->year, $month, $day)
                        ->setTime(rand(0,23), rand(0,59), rand(0,59));

            Document::create([
                'title' => fake()->word() . '.' . fake()->fileExtension(),
                'file_path' => fake()->filePath(),
                'category_id' => $categories_id[array_rand($categories_id)],
                'user_id' => $user_ids[array_rand($user_ids)],
                'sha' => fake()->sha1(),
                'size' => fake()->numberBetween(100, 10000),
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
    }
}
