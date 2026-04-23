<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductDashboardController;

Route::get('/', [LoginController::class, 'show'])->name('login.form');
Route::post('/login', [LoginController::class, 'submit'])->name('login.submit');

// Products
Route::get('/products/dashboard', [ProductDashboardController::class, 'index'])
    ->name('products.dashboard');

Route::get('/products/create', [ProductDashboardController::class, 'create'])
    ->name('products.create');

Route::post('/products', [ProductDashboardController::class, 'store'])
    ->name('products.store');

// ✅ Edit Route (المهم الجديد)
Route::get('/products/{id}/edit', [ProductDashboardController::class, 'edit'])
    ->name('products.edit');


// Debug routes
Route::get('/debug/login', function () {
    return "LOGIN PAGE OK (Controller/Route working)";
});

Route::get('/debug/products/dashboard', function () {
    return "DASHBOARD OK (Controller/Route working)";
});

Route::get('/debug/products/create', function () {
    return "CREATE FORM OK (Controller/Route working)";
});

Route::post('/debug/products/store', function () {
    return "STORE OK (POST received)";
});
Route::post('/products/{id}/update', [ProductDashboardController::class, 'update'])->name('products.update');

Route::get('/products/{id}/delete', [ProductDashboardController::class, 'delete'])->name('products.delete');
Route::get('/products/{id}', [ProductDashboardController::class, 'show'])->name('products.show');

Route::get('/products/search/live', [ProductDashboardController::class, 'liveSearch']);
