<?php

namespace App\Http\Controllers;

use App\Models\Libro;

class CatalogoController extends Controller
{
    // Listado público
    public function index()
    {
        $libros = Libro::with(['autor' => fn ($q) => $q->withCount('libros')])
            ->orderBy('titulo')
            ->get();

        return view('catalogo.index', compact('libros'));
    }

    // Detalle de un libro (solo con sesión)
    public function show(Libro $libro)
    {
        $libro->load('autor');

        return view('catalogo.show', compact('libro'));
    }
}