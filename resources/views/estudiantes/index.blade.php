@extends('adminlte::page')

@section('title', 'Ox-Be Estudiantes')

@section('content_header')

@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-2">
                <div class="card-body bg-light">
                    <div class="row">
                        <div class="col-12 text-light">
                            <small class="bg-primary px-2 py-1 rounded">
                                <strong>Lista de Estudiantes</strong>
                            </small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3 text-right">
                            <a href="{{route('estudiantes.create')}}" class="btn btn-dark">Registrar Estudiante</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 my-4">
                            <table class="table table-striped table-sm" id="cliente">
                                <thead>
                                    <th>No</th>
                                    <th>DNI</th>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Grado Actual</th>
                                    <th>Sección</th>
                                    <th>Teléfono del Tutor</th>
                                    <th>Correo del Tutor</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </thead>
                                <tbody>
                                    @foreach($estudiantes as $index => $estudiante)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $estudiante->dni }}</td>
                                            <td>{{ $estudiante->nombre }}</td>
                                            <td>{{ $estudiante->apellido }}</td>
                                            <td>{{ $estudiante->grado_actual }}</td>
                                            <td>{{ $estudiante->seccion }}</td>
                                            <td>{{ $estudiante->telefono_tutor }}</td>
                                            <td>{{ $estudiante->correo_tutor }}</td>
                                            <td>{{ ucfirst($estudiante->estado_estudiante) }}</td>
                                            <td>
                                                <a href="{{ route('estudiantes.edit', $estudiante->id) }}" class="btn btn-sm btn-primary">Editar</a>
                                                <form action="{{ route('estudiantes.destroy', $estudiante->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este estudiante?')">Eliminar</button>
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
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop
