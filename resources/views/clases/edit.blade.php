@extends('adminlte::page')

@section('title', 'Editar Clase')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-2 bg-light">
                <div class="card-body">
                    <h3 class="card-title mb-4">Editar Clase: {{ $clase->nombre_clase }}</h3>
                    <form action="{{ route('clases.update', $clase->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombre_clase" class="form-label"><strong>Nombre de la Clase</strong></label>
                            <input type="text" name="nombre_clase" class="form-control" value="{{ $clase->nombre_clase }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="grado" class="form-label"><strong>Grado</strong></label>
                            <input type="text" name="grado" class="form-control" value="{{ $clase->grado }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="seccion" class="form-label"><strong>Sección</strong></label>
                            <input type="text" name="seccion" class="form-control" value="{{ $clase->seccion }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar Clase</button>
                        <a href="{{ route('clases.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h4>Estudiantes Asignados a la Clase</h4>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>DNI</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clase->estudiantes as $estudiante)
                                <tr>
                                    <td>{{ $estudiante->id }}</td>
                                    <td>{{ $estudiante->nombre }}</td>
                                    <td>{{ $estudiante->apellido }}</td>
                                    <td>{{ $estudiante->dni }}</td>
                                    <td>
                                        <form action="{{ route('clases.removerEstudiante', ['clase' => $clase->id, 'estudiante' => $estudiante->id]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de quitar a este estudiante de la clase?')">Quitar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
