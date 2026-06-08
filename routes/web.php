<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Ruta de bienvenida (Página de inicio del proyecto)
Route::get('/', function () {
    return view('welcome');
});

// Panel de control (Dashboard principal protegido)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// GRUPO PROTEGIDO: Solo usuarios con sesión iniciada
Route::middleware('auth')->group(function () {
    
    // --- Rutas del Perfil de Usuario ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    
    // Soporta PUT para tu formulario y PATCH para pruebas unitarias
    Route::match(['put', 'patch'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Rutas del Gestor de Álbumes (CRUD) ---
    // Habilita únicamente index, store, show y destroy
    Route::resource('albums', AlbumController::class)
         ->except(['edit', 'update', 'create']);
});

// Carga las rutas de autenticación nativas de Laravel Breeze (Login, Registro, etc.)
require __DIR__.'/auth.php';