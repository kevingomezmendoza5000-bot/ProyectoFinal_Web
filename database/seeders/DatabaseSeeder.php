<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear Usuario Principal de Prueba
        User::firstOrCreate(
            ['email' => 'usuario@tienda.com'],
            [
                'name' => 'Samuel Aguilar',
                'password' => Hash::make('password123'),
                'phone' => '8888-8888',
                'address' => 'San José, Costa Rica',
                'email_verified_at' => now(),
            ]
        );

        // 2. Crear Categorías de Productos
        $electronica = Category::firstOrCreate(['slug' => 'electronica'], ['name' => 'Electrónica']);
        $ropa = Category::firstOrCreate(['slug' => 'ropa'], ['name' => 'Ropa y Moda']);
        $hogar = Category::firstOrCreate(['slug' => 'hogar'], ['name' => 'Hogar y Oficina']);

        // 3. Crear Productos de Prueba
        Product::firstOrCreate(
            ['name' => 'Laptop Gamer Pro 15"'],
            [
                'category_id' => $electronica->id,
                'description' => 'Laptop con procesador i7, 16GB RAM, SSD 1TB y tarjeta gráfica RTX 4060.',
                'price' => 650000.00,
                'stock' => 15,
                'image' => null,
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Smartphone OLED 128GB'],
            [
                'category_id' => $electronica->id,
                'description' => 'Teléfono inteligente de alta resolución con triple cámara 50MP.',
                'price' => 320000.00,
                'stock' => 20,
                'image' => null,
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Audífonos Bluetooth Noise Cancelling'],
            [
                'category_id' => $electronica->id,
                'description' => 'Audífonos inalámbricos con cancelación activa de ruido y 30 horas de batería.',
                'price' => 85000.00,
                'stock' => 30,
                'image' => null,
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Silla Ergonómica de Oficina'],
            [
                'category_id' => $hogar->id,
                'description' => 'Silla con soporte lumbar graduable, malla transpirable y descansabrazos 3D.',
                'price' => 125000.00,
                'stock' => 10,
                'image' => null,
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Chaqueta Impermeable Deportiva'],
            [
                'category_id' => $ropa->id,
                'description' => 'Chaqueta de alta resistencia al agua y viento, ideal para senderismo y exteriores.',
                'price' => 45000.00,
                'stock' => 25,
                'image' => null,
            ]
        );
    }
}
