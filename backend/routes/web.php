<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminRecipeController;
use App\Http\Controllers\AdminPurchaseDeleteController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminWeeklyReportController;
use App\Http\Controllers\CompraController;
use Illuminate\Support\Facades\Route;

Route::get('/acceso-mayores', fn () => view('acceso-mayores'))->name('age.notice');
Route::post('/acceso-mayores/confirmar', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'mayor_edad' => ['required', 'accepted'],
        'acepta_terminos' => ['required', 'accepted'],
    ]);
    $request->session()->put('eleven_mayor_edad', true);
    $request->session()->regenerate();
    return redirect()->route('home');
})->middleware('throttle:10,1')->name('age.confirm');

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

    // Registro de pedidos; no procesa pagos bancarios.
    Route::post('/compras/preparar', [CompraController::class, 'prepare'])->middleware('throttle:20,1')->name('orders.prepare');
    Route::get('/compras/finalizar', [CompraController::class, 'checkout'])->name('orders.checkout');
    Route::post('/compras/confirmar', [CompraController::class, 'confirm'])->middleware('throttle:5,1')->block(10,10)->name('orders.confirm');
    Route::get('/mis-compras', [CompraController::class, 'index'])->name('orders.index');
    Route::get('/mis-compras/{order}', [CompraController::class, 'show'])->name('orders.show');
    Route::get('/mis-compras/{order}/comprobante', [CompraController::class, 'receipt'])->name('orders.receipt');
    Route::get('/mis-compras/{order}/estado', [CompraController::class, 'status'])->name('orders.status');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-store'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/reportes/compras.csv', [AdminController::class, 'exportPurchases'])->name('reports.purchases');
    Route::get('/reportes/usuarios.csv', [AdminController::class, 'exportUsers'])->name('reports.users');
    Route::get('/reportes/compras.pdf', [AdminController::class, 'exportPurchasesPdf'])->name('reports.purchases.pdf');
    Route::get('/reportes/usuarios.pdf', [AdminController::class, 'exportUsersPdf'])->name('reports.users.pdf');
    Route::get('/reportes/mas-vendidos.csv', [AdminReportController::class, 'bestSellersCsv'])->name('reports.best-sellers.csv');
    Route::get('/reportes/mas-vendidos.pdf', [AdminReportController::class, 'bestSellersPdf'])->name('reports.best-sellers.pdf');
    Route::get('/reportes/inventario.csv', [AdminReportController::class, 'inventoryCsv'])->name('reports.inventory.csv');
    Route::get('/reportes/inventario.pdf', [AdminReportController::class, 'inventoryPdf'])->name('reports.inventory.pdf');
    Route::get('/reportes/semanal', [AdminWeeklyReportController::class, 'index'])->name('reports.weekly');
    Route::get('/reportes/semanal.csv', [AdminWeeklyReportController::class, 'csv'])->name('reports.weekly.csv');
    Route::get('/reportes/semanal.pdf', [AdminWeeklyReportController::class, 'pdf'])->name('reports.weekly.pdf');
    Route::get('/pedidos', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/pedidos/{order}/estado', [AdminOrderController::class, 'update'])->middleware('throttle:20,1')->name('orders.status.update');
    Route::delete('/ventas/{purchase}', [AdminPurchaseDeleteController::class, 'destroy'])->whereNumber('purchase')->middleware('throttle:3,10')->name('sales.destroy');
    Route::get('/recetario/crear', [AdminRecipeController::class, 'create'])->name('recipes.create');
    Route::post('/recetario', [AdminRecipeController::class, 'store'])->name('recipes.store');
    Route::get('/recetario/{recipe}/editar', [AdminRecipeController::class, 'edit'])->name('recipes.edit');
    Route::put('/recetario/{recipe}', [AdminRecipeController::class, 'update'])->name('recipes.update');
    Route::patch('/recetario/{recipe}/estado', [AdminRecipeController::class, 'toggle'])->name('recipes.toggle');
    Route::delete('/recetario/{recipe}', [AdminRecipeController::class, 'destroy'])->name('recipes.destroy');
    Route::get('/usuarios/crear', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/usuarios', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/usuarios/{user}/editar', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/usuarios/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/usuarios/{user}/estado', [AdminUserController::class, 'toggle'])->name('users.toggle');
    Route::get('/productos/crear', [ProductController::class, 'create'])->name('products.create');
    Route::post('/productos', [ProductController::class, 'store'])->name('products.store');
    Route::get('/productos/{product}/editar', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/productos/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/productos/{product}/estado', [ProductController::class, 'toggle'])->name('products.toggle');
});

// Los pedidos y sus detalles usan las tablas originales compra y product_compra.
