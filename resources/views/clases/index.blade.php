@extends('adminlte::page')

@section('title', 'Clases')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-sm rounded">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Listado de Clases</h3>
                    <a href="{{ route('clases.create') }}" class="btn btn-success btn-lg shadow" style="margin-left: auto;"><i class="fas fa-plus-circle"></i> Agregar Nueva Clase</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre de la Clase</th>
                                    <th>Grado</th>
                                    <th>Sección</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($clases as $clase)
                                    <tr>
                                        <td>{{ $clase->id }}</td>
                                        <td>{{ $clase->nombre_clase }}</td>
                                        <td>{{ $clase->grado }}</td>
                                        <td>{{ $clase->seccion }}</td>
                                        <td>
                                            <a href="{{ route('clases.edit', $clase->id) }}" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i> Editar</a>
                                            <a href="{{ route('clases.asignarEstudiantes', $clase->id) }}" class="btn btn-sm btn-info me-1"><i class="fas fa-user-plus"></i> Asignar Estudiantes</a>
                                            <a href="{{ route('clases.show', $clase->id) }}" class="btn btn-sm btn-dark me-1"><i class="fas fa-history"></i> Ver Historial</a>

                                            <a href="{{ route('asistencias.registrar', $clase->id) }}" class="btn btn-sm btn-success me-1"><i class="fas fa-check-circle"></i> Pasar Asistencia</a>
                                            <form action="{{ route('clases.destroy', $clase->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar esta clase?')">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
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
@stop
