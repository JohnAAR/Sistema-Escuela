@extends('adminlte::page')

@section('title', 'Listado de Maestros')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-sm rounded">
                <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
                    <h3 class="card-title mb-0">Listado de Maestros</h3>
                    <a href="{{ route('maestros.create') }}" class="btn btn-success btn-lg shadow ms-auto" style="margin-left: auto;">
                        <i class="fas fa-plus-circle"></i> Agregar Nuevo Maestro
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Teléfono</th>
                                    <th>Especialidad</th>
                                    <th>Asignar Clases</th>
                                    </tr>
                                </thead>
                            <tbody>
                                @foreach($maestros as $maestro)
                                    <tr>
                                        <td>{{ $maestro->id }}</td>
                                        <td>{{ $maestro->nombre }} {{ $maestro->apellido }}</td>
                                        <td>{{ $maestro->email }}</td>
                                        <td>{{ $maestro->telefono }}</td>
                                        <td>{{ $maestro->especialidad }}</td>
                                        <td>
                                            <a href="{{ route('maestros.asignarClases', $maestro->id) }}" class="btn btn-sm btn-info me-1">
                                                <i class="fas fa-chalkboard-teacher"></i> Asignar Clases
                                            </a>
                                            <a href="{{ route('maestros.edit', $maestro->id) }}" class="btn btn-sm btn-warning me-1">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                            <form action="{{ route('maestros.destroy', $maestro->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este maestro?')">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        {{ $maestros->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
