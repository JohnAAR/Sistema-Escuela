@extends('adminlte::page')

@section('title', 'Listado de Notas')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-sm rounded">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Listado de Notas</h3>
                    <a href="{{ route('notas.create') }}" class="btn btn-success btn-lg shadow">
                        <i class="fas fa-plus-circle"></i> Agregar Nueva Nota
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Estudiante</th>
                                    <th>Clase</th>
                                    <th>Maestro</th>
                                    <th>Nota</th>
                                    <th>Descripción</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($notas as $nota)
                                    <tr>
                                        <td>{{ $nota->id }}</td>
                                        <td>{{ $nota->estudiante->nombre }} {{ $nota->estudiante->apellido }}</td>
                                        <td>{{ $nota->clase->nombre_clase }}</td>
                                        <td>{{ $nota->maestro->nombre }} {{ $nota->maestro->apellido }}</td>
                                        <td>{{ $nota->nota }}</td>
                                        <td>{{ $nota->descripcion }}</td>
                                        <td>
                                            <a href="{{ route('notas.edit', $nota->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                            <form action="{{ route('notas.destroy', $nota->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar esta nota?')">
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
                        {{ $notas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
