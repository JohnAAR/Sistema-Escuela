@extends('adminlte::page')

@section('title', 'Asignar Estudiantes a Clase')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-2 bg-light">
                <div class="card-body">
                    <h3>Asignar Estudiantes a Clase: {{ $clase->nombre_clase }}</h3>
                    <form action="{{ route('clases.guardarAsignacionEstudiantes', $clase->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="estudiantes" class="form-label"><strong>Estudiantes</strong></label>
                            <div class="form-group">
                                @foreach($estudiantes as $estudiante)
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="estudiantes[]" value="{{ $estudiante->id }}"
                                               {{ in_array($estudiante->id, $clase->estudiantes->pluck('id')->toArray()) ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $estudiante->nombre }} {{ $estudiante->apellido }} - DNI: {{ $estudiante->dni }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Asignar Estudiantes</button>
                        <a href="{{ route('clases.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
