@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-1">{{ $libro->titulo }}</h1>
    <p class="text-muted mb-4">{{ $libro->autor->apellidos }}, {{ $libro->autor->nombre }}</p>

    <dl class="row">
        <dt class="col-sm-3">ISBN</dt>
        <dd class="col-sm-9">{{ $libro->isbn }}</dd>

        <dt class="col-sm-3">Año de publicación</dt>
        <dd class="col-sm-9">{{ $libro->anio_publicacion }}</dd>

        <dt class="col-sm-3">Páginas</dt>
        <dd class="col-sm-9">{{ $libro->paginas ?? '-' }}</dd>

        <dt class="col-sm-3">Sinopsis</dt>
        <dd class="col-sm-9">{{ $libro->sinopsis ?? 'Este libro no tiene sinopsis.' }}</dd>
    </dl>

    <a href="{{ route('catalogo.index') }}" class="btn btn-secondary">Volver al catálogo</a>
</div>
@endsection