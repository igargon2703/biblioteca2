@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Mi cuenta</h1>

    <div class="card mb-4">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nombre</dt>
                <dd class="col-sm-9">{{ auth()->user()->name }}</dd>

                <dt class="col-sm-3">Correo</dt>
                <dd class="col-sm-9">{{ auth()->user()->email }}</dd>

                <dt class="col-sm-3">Rol</dt>
                <dd class="col-sm-9">{{ auth()->user()->role }}</dd>
            </dl>
        </div>
    </div>

    <a href="{{ route('catalogo.index') }}" class="btn btn-primary">Ver catálogo</a>
    <a href="{{ route('perfil.edit') }}" class="btn btn-outline-primary">Editar perfil</a>
</div>
@endsection