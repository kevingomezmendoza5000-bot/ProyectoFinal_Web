<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $perfumes = Category::updateOrCreate(
            ['slug' => 'perfumes'],
            ['name' => 'Perfumes']
        );

        $maquillaje = Category::updateOrCreate(
            ['slug' => 'maquillaje'],
            ['name' => 'Maquillaje']
        );

        $cuidadoPersonal = Category::updateOrCreate(
            ['slug' => 'cuidado-personal'],
            ['name' => 'Cuidado Personal']
        );

        Product::updateOrCreate(
            ['name' => 'Perfume Elegance'],
            [
                'category_id' => $perfumes->id,
                'description' => 'Fragancia elegante para uso diario.',
                'price' => 25000,
                'stock' => 12,
                'image' => 'products/perfume-elegance.jpg',
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Perfume Night'],
            [
                'category_id' => $perfumes->id,
                'description' => 'Fragancia intensa para ocasiones especiales.',
                'price' => 32000,
                'stock' => 8,
                'image' => 'products/perfume-night.webp',
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Labial Rojo'],
            [
                'category_id' => $maquillaje->id,
                'description' => 'Labial de larga duración en tono rojo.',
                'price' => 7500,
                'stock' => 20,
                'image' => 'products/labial-rojo.webp',
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Base Facial'],
            [
                'category_id' => $maquillaje->id,
                'description' => 'Base de maquillaje de cobertura media.',
                'price' => 12000,
                'stock' => 15,
                'image' => 'products/base-facial.jpg',
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Crema Hidratante'],
            [
                'category_id' => $cuidadoPersonal->id,
                'description' => 'Crema hidratante para uso diario.',
                'price' => 9500,
                'stock' => 10,
                'image' => 'products/crema-hidratante.webp',
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Gel de Limpieza Facial'],
            [
                'category_id' => $cuidadoPersonal->id,
                'description' => 'Gel suave para limpieza facial.',
                'price' => 8500,
                'stock' => 18,
                'image' => 'products/gel-limpieza-facial.jpg',
            ]
        );
    }
}