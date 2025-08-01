@extends('adminlte::page')

@section('title', 'Registrar Asistencia')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-sm rounded">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Registrar Asistencia para la Clase: {{ $clase->nombre_clase }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('asistencias.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_clase" value="{{ $clase->id }}">
                        <div class="mb-3">
                            <label for="fecha" class="form-label"><strong>Fecha</strong></label>
                            <input type="date" name="fecha" class="form-control" value="{{ now()->toDateString() }}" readonly required>

                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Estudiante</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($clase->estudiantes as $estudiante)
                                        <tr>
                                            <td class="align-middle">{{ $estudiante->nombre }} {{ $estudiante->apellido }}</td>
                                            <td>
                                                <select name="estado[{{ $estudiante->id }}]" class="form-control">
                                                    <option value="presente">Presente</option>
                                                    <option value="ausente">Ausente</option>
                                                    <option value="tarde">Tarde</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success btn-lg me-3 shadow"><i class="fas fa-save"></i> Guardar Asistencia</button>
                            <a href="{{ route('clases.index') }}" class="btn btn-secondary btn-lg shadow"><i class="fas fa-times"></i> Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
