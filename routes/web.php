<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\producto\CategoriasController;
use App\Http\Controllers\producto\ProductosController;

// Redirección de la raíz '/' al listado de productos usando la ruta nombrada
Route::get('/', function () {
    return redirect()->route('productos.index');
})->name('home');

// Grupo de rutas protegidas por autenticación
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// ==========================================
// AGRUPACIÓN DE RUTAS: PRODUCTOS
// ==========================================
Route::prefix('productos')->group(function () {
    Route::get('/', [ProductosController::class, 'index'])->name('productos.index');
    Route::get('/create', [ProductosController::class, 'create'])->name('productos.create');
    Route::post('/', [ProductosController::class, 'store'])->name('productos.store');
    Route::get('/{producto}', [ProductosController::class, 'show'])->name('productos.show');
    Route::get('/{producto}/edit', [ProductosController::class, 'edit'])->name('productos.edit');
    Route::put('/{producto}', [ProductosController::class, 'update'])->name('productos.update');
    Route::delete('/{producto}', [ProductosController::class, 'destroy'])->name('productos.destroy');
});

// ==========================================
// AGRUPACIÓN DE RUTAS: TIPOS DE PRODUCTOS (CATEGORÍAS)
// ==========================================
Route::prefix('categorias')->group(function () {
    Route::get('/', [CategoriasController::class, 'index'])->name('categorias.index');
    Route::get('/create', [CategoriasController::class, 'create'])->name('categorias.create');
    Route::post('/', [CategoriasController::class, 'store'])->name('categorias.store');
    Route::get('/{categoria}', [CategoriasController::class, 'show'])->name('categorias.show');
    Route::get('/{categoria}/edit', [CategoriasController::class, 'edit'])->name('categorias.edit');
    Route::put('/{categoria}', [CategoriasController::class, 'update'])->name('categorias.update');
    Route::delete('/{categoria}', [CategoriasController::class, 'destroy'])->name('categorias.destroy');
});

require __DIR__ . '/settings.php';
