<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Portada: cualquiera
Route::get('/', [MainController::class, 'index'])->name('index');

// Login, logout y registro (sin recuperar contraseña ni verificación de correo)
Auth::routes([
    'register' => true,
    'reset'    => false,
    'verify'   => false,
    'confirm'  => false,
]);

// Mi cuenta: usuario autenticado
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

// Zona de administración: solo administrador
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::resource('autor', AutorController::class)->only(['index', 'create', 'store']);
    Route::resource('libro', LibroController::class)->only(['index', 'create', 'store']);
});

// Catálogo: listado público, detalle con sesión
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo/{libro}', [CatalogoController::class, 'show'])->name('catalogo.show')->middleware('auth');

// Perfil (con sesión)
Route::middleware('auth')->group(function () {
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
});