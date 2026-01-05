<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserAdminController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

// Rutas para Productos (CRUD completo)
Route::resource('products', ProductController::class);

// Rutas para Categorías
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

// Rutas para Usuarios Internos
Route::get('/user-admins', [UserAdminController::class, 'index'])->name('user-admins.index');
Route::get('/user-admins/create', [UserAdminController::class, 'create'])->name('user-admins.create');
Route::post('/user-admins', [UserAdminController::class, 'store'])->name('user-admins.store');
