<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Página de bienvenida (landing pública, sin login)
Route::get('/', function () {
    return view('welcome');
});

// Panel principal después de loguearse. Requiere estar autenticado ('auth')
// y con el email verificado ('verified').
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grupo de rutas del perfil de usuario: todas requieren sesión iniciada ('auth').
Route::middleware('auth')->group(function () {

    // Muestra el formulario para ver/editar los datos personales del usuario.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    // Procesa el formulario anterior y guarda los cambios (name, email, phone, address).
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Elimina la cuenta del usuario (pide confirmar con su contraseña).
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Muestra el historial de pedidos del usuario logueado.
    Route::get('/profile/pedidos', [ProfileController::class, 'orders'])->name('profile.orders');
});

// Rutas de autenticación generadas por Breeze: registro, login, logout,
// recuperación de contraseña, verificación de email.
require __DIR__.'/auth.php';