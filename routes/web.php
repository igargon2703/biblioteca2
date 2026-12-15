<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\PerfilController;

// Portada: cualquiera
Route::get('/', [MainController::class, 'index'])->name('index');

// Login y logout (sin registro, sin recuperar contraseña, sin verificación)
Auth::routes([
    'register' => true,
    'reset'    => false,
    'verify'   => false,
    'confirm'  => false,
]);

// Usuario autenticado
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

// Zona de administración: solo administrador
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::resource('autor', AutorController::class)->only(['index', 'create', 'store']);
    Route::resource('libro', LibroController::class)->only(['index', 'create', 'store']);
});

// Catálogo
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo/{libro}', [CatalogoController::class, 'show'])->name('catalogo.show')->middleware('auth');

// Perfil (con sesión)
Route::middleware('auth')->group(function () {
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
});