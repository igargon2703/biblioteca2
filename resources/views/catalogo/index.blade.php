@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Catálogo</h1>

    @if ($libros->isEmpty())
        <div class="alert alert-info">Todavía no hay libros en el catálogo.</div>
    @else
        @guest
            <div class="alert alert-secondary">
                <a href="{{ route('login') }}">Inicia sesión</a> o
                <a href="{{ route('register') }}">regístrate</a> para ver el detalle de cada libro.
            </div>
        @endguest

        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Año</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($libros as $libro)
                    <tr>
                        <td>{{ $libro->titulo }}</td>
                        <td>
                            {{ $libro->autor->apellidos }}, {{ $libro->autor->nombre }}
                            <span class="badge bg-secondary">
                                {{ $libro->autor->libros_count }} {{ $libro->autor->libros_count == 1 ? 'libro' : 'libros' }}
                            </span>
                        </td>
                        <td>{{ $libro->anio_publicacion }}</td>
                        <td class="text-end">
                            @auth
                                <a href="{{ route('catalogo.show', $libro) }}" class="btn btn-sm btn-primary">Ver detalle</a>
                            @endauth
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection