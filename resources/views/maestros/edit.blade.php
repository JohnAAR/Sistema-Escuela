@extends('layouts.app') {{-- Asumo que sigue usando 'layouts.app' --}}

@section('content')
<div class="container">
    <h2>Editar Maestro</h2> {{-- Título cambiado --}}
    {{-- La acción apunta al método 'update' y necesita el ID del maestro --}}
    {{-- El método POST se usa, pero Laravel lo interpretará como PUT/PATCH gracias a @method --}}
    <form action="{{ route('maestros.update', $maestro->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- O @method('PATCH') --}}

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            {{-- Precargar el valor actual del nombre del maestro --}}
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $maestro->nombre) }}" required>
            @error('nombre')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido</label>
            {{-- Precargar el valor actual del apellido del maestro --}}
            <input type="text" name="apellido" class="form-control" value="{{ old('apellido', $maestro->apellido) }}" required>
            @error('apellido')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            {{-- Precargar el valor actual del email del maestro --}}
            <input type="email" name="email" class="form-control" value="{{ old('email', $maestro->email) }}" required>
            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            {{-- Precargar el valor actual del teléfono del maestro --}}
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $maestro->telefono) }}">
            @error('telefono')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Dirección</label>
            {{-- Precargar el valor actual de la dirección del maestro --}}
            <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $maestro->direccion) }}">
            @error('direccion')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="especialidad" class="form-label">Especialidad</label>
            {{-- Precargar el valor actual de la especialidad del maestro --}}
            <input type="text" name="especialidad" class="form-control" value="{{ old('especialidad', $maestro->especialidad) }}">
            @error('especialidad')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Actualizar Maestro</button> {{-- Texto del botón cambiado --}}
        <a href="{{ route('maestros.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection