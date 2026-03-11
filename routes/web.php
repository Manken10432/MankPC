<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/servicios', [ServiceController::class, 'index'])->name('services.index');
Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
Route::get('/contacto', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contacto', [ContactController::class, 'store'])->name('contact.store');

// Redirección de /dashboard a /admin/dashboard
Route::redirect('/dashboard', '/admin/dashboard')->middleware('auth');

// Rutas administrativas (requieren autenticación)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD completo de productos
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);

    // CRUD completo de servicios
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);

    // Gestión de consultas (solo lectura y actualización de estado)
    Route::resource('inquiries', \App\Http\Controllers\Admin\InquiryController::class)
        ->only(['index', 'show', 'update']);
});

require __DIR__.'/settings.php';
