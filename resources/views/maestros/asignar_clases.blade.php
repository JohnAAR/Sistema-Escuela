@extends('adminlte::page')

@section('title', 'Asignar Clases')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-sm rounded">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">Asignar Clases a: {{ $maestro->nombre }} {{ $maestro->apellido }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('maestros.guardarAsignacionClases', $maestro->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="clases" class="form-label"><strong>Clases Disponibles</strong></label>
                            <select name="clases[]" id="clases" class="form-control" multiple>
                                @foreach($clases as $clase)
                                    <option value="{{ $clase->id }}" {{ $maestro->clases->contains($clase->id) ? 'selected' : '' }}>
                                        {{ $clase->nombre_clase }} - {{ $clase->grado }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">Guardar Asignaciones</button>
                        <a href="{{ route('maestros.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
