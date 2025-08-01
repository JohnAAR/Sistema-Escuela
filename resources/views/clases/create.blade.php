@extends('adminlte::page')

@section('title', 'Crear Clase')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-2 bg-light">
                <div class="card-body">
                    <form action="{{ route('clases.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nombre_clase" class="form-label"><strong>Nombre de la Clase</strong></label>
                            <input type="text" name="nombre_clase" class="form-control" placeholder="Nombre de la Clase" required>
                        </div>
                        <div class="mb-3">
                            <label for="grado" class="form-label"><strong>Grado</strong></label>
                            <input type="text" name="grado" class="form-control" placeholder="Grado" required>
                        </div>
                        <div class="mb-3">
                            <label for="seccion" class="form-label"><strong>Sección</strong></label>
                            <input type="text" name="seccion" class="form-control" placeholder="Sección">
                        </div>
                        <button type="submit" class="btn btn-success">Guardar Clase</button>
                        <a href="{{ route('clases.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
