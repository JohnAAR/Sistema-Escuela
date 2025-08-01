@extends('adminlte::page')

@section('title', 'Editar Nota') {{-- Título cambiado para indicar edición --}}

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-sm rounded">
                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center"> {{-- Color del encabezado cambiado a warning --}}
                    <h3 class="card-title mb-0">Editar Nota</h3>
                </div>
                <div class="card-body">
                    {{-- La acción apunta al método 'update' y necesita el ID de la nota --}}
                    {{-- El método POST se usa, pero Laravel lo interpretará como PUT/PATCH gracias a @method --}}
                    <form action="{{ route('notas.update', $nota->id) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- O @method('PATCH') --}}

                        <div class="mb-3">
                            <label for="estudiante_id" class="form-label"><strong>Estudiante</strong></label>
                            <select name="estudiante_id" class="form-control" required>
                                <option value="">Seleccione un estudiante</option>
                                @foreach($estudiantes as $estudiante)
                                    {{-- Marcar la opción seleccionada si coincide con el estudiante_id de la nota --}}
                                    <option value="{{ $estudiante->id }}" {{ $estudiante->id == $nota->estudiante_id ? 'selected' : '' }}>
                                        {{ $estudiante->nombre }} {{ $estudiante->apellido }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="clase_id" class="form-label"><strong>Clase</strong></label>
                            <select name="clase_id" class="form-control" required>
                                <option value="">Seleccione una clase</option>
                                @foreach($clases as $clase)
                                    {{-- Marcar la opción seleccionada --}}
                                    <option value="{{ $clase->id }}" {{ $clase->id == $nota->clase_id ? 'selected' : '' }}>
                                        {{ $clase->nombre_clase }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="maestro_id" class="form-label"><strong>Maestro</strong></label>
                            <select name="maestro_id" class="form-control" required>
                                <option value="">Seleccione un maestro</option>
                                @foreach($maestros as $maestro)
                                    {{-- Marcar la opción seleccionada --}}
                                    <option value="{{ $maestro->id }}" {{ $maestro->id == $nota->maestro_id ? 'selected' : '' }}>
                                        {{ $maestro->nombre }} {{ $maestro->apellido }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="nota" class="form-label"><strong>Nota</strong></label>
                            {{-- Precargar el valor actual de la nota --}}
                            <input type="number" name="nota" class="form-control" step="0.01" min="0" max="100" value="{{ old('nota', $nota->nota) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label"><strong>Descripción (opcional)</strong></label>
                            {{-- Precargar la descripción actual --}}
                            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $nota->descripcion) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-warning btn-lg me-3 shadow"><i class="fas fa-edit"></i> Actualizar Nota</button> {{-- Texto y icono de botón cambiados --}}
                            <a href="{{ route('notas.index') }}" class="btn btn-secondary btn-lg shadow"><i class="fas fa-times"></i> Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop