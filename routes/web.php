<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

// Página de bienvenida (landing pública, sin login)
Route::get('/', function () {
    return view('welcome');
});

// Catálogo público de productos
Route::get('/productos', [ProductController::class, 'index'])
    ->name('products.index');

// Detalle de un producto
Route::get('/productos/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// Carrito de compras
Route::get('/carrito', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/carrito/agregar/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/carrito/actualizar/{product}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/carrito/eliminar/{product}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::delete('/carrito/vaciar', [CartController::class, 'clear'])
    ->name('cart.clear');

// Panel principal después de loguearse. Requiere estar autenticado ('auth')
// y con el email verificado ('verified').
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grupo de rutas protegidas: requieren sesión iniciada ('auth').
Route::middleware('auth')->group(function () {

    // Muestra el formulario para ver/editar los datos personales del usuario.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    // Procesa el formulario anterior y guarda los cambios (name, email, phone, address).
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Elimina la cuenta del usuario (pide confirmar con su contraseña).
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Muestra el historial de pedidos del usuario logueado.
    Route::get('/profile/pedidos', [ProfileController::class, 'orders'])->name('profile.orders');

    // Pasarela de Pago & Proceso de Compra (Checkout)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/confirmacion/{order}', [CheckoutController::class, 'show'])->name('checkout.show');

    //Reportes
    Route::get('/reportes', [ReportController::class, 'index'])
    ->name('reports.index');
    Route::get('/reportes/ventas-mensuales', [ReportController::class, 'monthly'])
    ->name('reports.monthly');
    Route::get('/reportes/ventas-cliente', [ReportController::class, 'customer'])
    ->name('reports.customer');
});

// Rutas de autenticación generadas por Breeze: registro, login, logout,
// recuperación de contraseña, verificación de email.
require __DIR__.'/auth.php';