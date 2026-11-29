<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CompraAcademicaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
Route::get('/recetario', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recuperar', [AuthController::class, 'showPasswordHelp'])->name('password.help');
Route::post('/recuperar', [AuthController::class, 'requestPasswordReset'])->middleware('throttle:3,10')->name('password.help.store');
Route::get('/restablecer/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/restablecer', [AuthController::class, 'resetPassword'])->middleware('throttle:5,10')->name('password.reset.update');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/perfil', [AuthController::class, 'profile'])->name('profile');
    Route::put('/perfil', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Práctica académica sobre compra y product_compra; sin tarjeta real ni cobros.
    Route::post('/compras/preparar', [CompraAcademicaController::class, 'prepare'])->middleware('throttle:20,1')->name('orders.prepare');
    Route::get('/compras/finalizar', [CompraAcademicaController::class, 'checkout'])->name('orders.checkout');
    Route::post('/compras/confirmar', [CompraAcademicaController::class, 'confirm'])->middleware('throttle:5,1')->block(10,10)->name('orders.confirm');
    Route::get('/mis-compras', [CompraAcademicaController::class, 'index'])->name('orders.index');
    Route::get('/mis-compras/{order}', [CompraAcademicaController::class, 'show'])->name('orders.show');
    Route::get('/mis-compras/{order}/comprobante', [CompraAcademicaController::class, 'receipt'])->name('orders.receipt');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-store'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/reportes/compras.csv', [AdminController::class, 'exportPurchases'])->name('reports.purchases');
    Route::get('/reportes/usuarios.csv', [AdminController::class, 'exportUsers'])->name('reports.users');
    Route::get('/usuarios/crear', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/usuarios', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/usuarios/{user}/editar', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/usuarios/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/usuarios/{user}/estado', [AdminUserController::class, 'toggle'])->name('users.toggle');
    Route::delete('/usuarios/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::get('/productos/crear', [ProductController::class, 'create'])->name('products.create');
    Route::post('/productos', [ProductController::class, 'store'])->name('products.store');
    Route::get('/productos/{product}/editar', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/productos/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/productos/{product}/estado', [ProductController::class, 'toggle'])->name('products.toggle');
});

// Todos los registros académicos se guardan en las tablas originales compra y product_compra.
