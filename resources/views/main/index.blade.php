@extends('layouts.app')

@section('content')
<div class="container">
    <div class="p-5 bg-white rounded shadow-sm">
        <h1 class="display-5">Minibiblioteca del barrio</h1>
        <p class="fs-5">Consulta todos los libros de nuestra biblioteca en el catálogo.</p>

        <a href="{{ route('catalogo.index') }}" class="btn btn-primary btn-lg">Ver catálogo</a>

        @guest
            <p class="mt-3 mb-0">
                <a href="{{ route('register') }}">Regístrate</a> para ver el detalle de cada libro.
            </p>
        @endguest
    </div>
</div>
@endsection