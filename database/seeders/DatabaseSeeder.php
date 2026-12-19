<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Reference data for registration/filters.
     * Demo merchants: php artisan db:seed --class=DemoNegocioSeeder (local only).
     */
    public function run(): void
    {
        $categories = [
            ['Restaurantes', 'restaurantes', 'utensils', 1],
            ['Farmacias', 'farmacias', 'pill', 2],
            ['Ferreterías', 'ferreterias', 'hammer', 3],
            ['Supermercados', 'supermercados', 'shopping-cart', 4],
            ['Belleza', 'belleza', 'scissors', 5],
            ['Gimnasios', 'gimnasios', 'dumbbell', 6],
            ['Mascotas', 'mascotas', 'paw-print', 7],
            ['Entretenimiento', 'entretenimiento', 'clapperboard', 8],
            ['Cafeterías', 'cafeterias', 'coffee', 9],
            ['Tecnología', 'tecnologia', 'smartphone', 10],
            ['Educación', 'educacion', 'book-open', 11],
        ];

        foreach ($categories as $row) {
            Category::query()->firstOrCreate(
                ['slug' => $row[1]],
                [
                    'name' => $row[0],
                    'icon' => $row[2],
                    'sort_order' => $row[3],
                ],
            );
        }
    }
}
