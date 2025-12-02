<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;

// Rutas REST de Categorías y Productos
Route::resource('categories', CategoriesController::class);
Route::resource('products', ProductsController::class);

// Categorías + Productos
Route::get('categories-products', [CategoriesController::class, 'categoriasConProductos'])
    ->name('categories.products');

// Inventario (ahora con controlador)
Route::get('inventory', [InventoryController::class, 'index'])
    ->name('inventory');

// Página principal
Route::get('/', function () {
    return view('welcome');
});

// Perfil (ahora con controlador)
Route::get('/perfil', [ProfileController::class, 'show'])
    ->name('perfil');
