@extends('adminlte::page')

@section('title', 'Registrar Nueva Nota')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-sm rounded">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Registrar Nueva Nota</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('notas.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="estudiante_id" class="form-label"><strong>Estudiante</strong></label>
                            <select name="estudiante_id" class="form-control" required>
                                <option value="">Seleccione un estudiante</option>
                                @foreach($estudiantes as $estudiante)
                                    <option value="{{ $estudiante->id }}">{{ $estudiante->nombre }} {{ $estudiante->apellido }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="clase_id" class="form-label"><strong>Clase</strong></label>
                            <select name="clase_id" class="form-control" required>
                                <option value="">Seleccione una clase</option>
                                @foreach($clases as $clase)
                                    <option value="{{ $clase->id }}">{{ $clase->nombre_clase }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="maestro_id" class="form-label"><strong>Maestro</strong></label>
                            <select name="maestro_id" class="form-control" required>
                                <option value="">Seleccione un maestro</option>
                                @foreach($maestros as $maestro)
                                    <option value="{{ $maestro->id }}">{{ $maestro->nombre }} {{ $maestro->apellido }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nota" class="form-label"><strong>Nota</strong></label>
                            <input type="number" name="nota" class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label"><strong>Descripción (opcional)</strong></label>
                            <textarea name="descripcion" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success btn-lg me-3 shadow"><i class="fas fa-save"></i> Guardar Nota</button>
                            <a href="{{ route('notas.index') }}" class="btn btn-secondary btn-lg shadow"><i class="fas fa-times"></i> Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
