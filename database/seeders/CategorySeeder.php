<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Laptops', 'description' => 'Portátiles para trabajo y gaming'],
            ['name' => 'Periféricos', 'description' => 'Teclados, mouse, monitores'],
            ['name' => 'Componentes', 'description' => 'RAM, discos duros, tarjetas gráficas'],
            ['name' => 'Accesorios', 'description' => 'Cables, mochilas, soportes'],
        ];

        foreach ($categories as $category) {
            $cat = Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => true,
            ]);

            // Crear 10 productos por cada categoría
            Product::factory(10)->create([
                'category_id' => $cat->id,
            ]);
        }
    }
}
