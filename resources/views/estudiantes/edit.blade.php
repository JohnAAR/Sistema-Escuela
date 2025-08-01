@extends('adminlte::page')

@section('title', 'Editar Estudiante')

@section('content_header')

@stop

@section('content')
   <div class="row">
        <div class="col-12">
            <div class="card mt-2 bg-light">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <small class="bg-dark px-2 py-1 rounded text-light">
                                <strong>Editar estudiante</strong>
                            </small>
                        </div>
                    </div>
                    <form action="{{ route('estudiantes.update', $estudiante->id) }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row text-center text fst-italic mt-2">
                        <!-- Datos del Estudiante -->
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>DNI</strong></label>
                            <input type="text" name="dni" class="form-control" placeholder="Agregar el DNI" maxlength="13" value="{{ $estudiante->dni }}" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Nombre</strong></label>
                            <input type="text" name="nombre" class="form-control" placeholder="Agregar nombre" maxlength="100" value="{{ $estudiante->nombre }}" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Apellido</strong></label>
                            <input type="text" name="apellido" class="form-control" placeholder="Agregar apellido" maxlength="100" value="{{ $estudiante->apellido }}" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Fecha de Nacimiento</strong></label>
                            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ $estudiante->fecha_nacimiento }}" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Género</strong></label>
                            <select name="genero" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="masculino" {{ $estudiante->genero == 'masculino' ? 'selected' : '' }}>Masculino</option>
                                <option value="femenino" {{ $estudiante->genero == 'femenino' ? 'selected' : '' }}>Femenino</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Grado Actual</strong></label>
                            <input type="text" name="grado_actual" class="form-control" placeholder="Agregar grado actual" maxlength="50" value="{{ $estudiante->grado_actual }}" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Sección</strong></label>
                            <input type="text" name="seccion" class="form-control" placeholder="Agregar sección" maxlength="50" value="{{ $estudiante->seccion }}" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Dirección</strong></label>
                            <input type="text" name="direccion" class="form-control" placeholder="Agregar dirección" maxlength="200" value="{{ $estudiante->direccion }}" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Teléfono del Tutor</strong></label>
                            <input type="text" name="telefono_tutor" class="form-control" placeholder="Agregar teléfono del tutor" maxlength="20" value="{{ $estudiante->telefono_tutor }}" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Correo del Tutor</strong></label>
                            <input type="email" name="correo_tutor" class="form-control" placeholder="Agregar correo del tutor" maxlength="100" value="{{ $estudiante->correo_tutor }}" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Teléfono de Emergencia</strong></label>
                            <input type="text" name="telefono_emergencia" class="form-control" placeholder="Agregar teléfono de emergencia" maxlength="20" value="{{ $estudiante->telefono_emergencia }}" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Nombre del Tutor</strong></label>
                            <input type="text" name="nombre_tutor" class="form-control" placeholder="Agregar nombre del tutor" maxlength="100" value="{{ $estudiante->nombre_tutor }}" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Ocupación del Tutor</strong></label>
                            <input type="text" name="ocupacion_tutor" class="form-control" placeholder="Agregar ocupación del tutor" maxlength="100" value="{{ $estudiante->ocupacion_tutor }}" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Relación con el Tutor</strong></label>
                            <input type="text" name="relacion_tutor" class="form-control" placeholder="Agregar relación con el tutor" maxlength="50" value="{{ $estudiante->relacion_tutor }}" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Año de Ingreso</strong></label>
                            <input type="number" name="año_ingreso" class="form-control" value="{{ $estudiante->año_ingreso }}" readonly>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Estado del Estudiante</strong></label>
                            <select name="estado_estudiante" class="form-control" required>
                                <option value="activo" {{ $estudiante->estado_estudiante == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="egresado" {{ $estudiante->estado_estudiante == 'egresado' ? 'selected' : '' }}>Egresado</option>
                                <option value="retirado" {{ $estudiante->estado_estudiante == 'retirado' ? 'selected' : '' }}>Retirado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Beca</strong></label>
                            <select name="beca" id="beca" class="form-control" required>
                                <option value="0" {{ !$estudiante->beca ? 'selected' : '' }}>No</option>
                                <option value="1" {{ $estudiante->beca ? 'selected' : '' }}>Sí</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Tipo de Beca</strong></label>
                            <select name="tipo_beca" id="tipo_beca" class="form-control" autocomplete="off">
                                @if($estudiante->beca)
                                    <option value="academica" {{ $estudiante->tipo_beca == 'academica' ? 'selected' : '' }}>Académica</option>
                                    <option value="deportiva" {{ $estudiante->tipo_beca == 'deportiva' ? 'selected' : '' }}>Deportiva</option>
                                    <option value="cultural" {{ $estudiante->tipo_beca == 'cultural' ? 'selected' : '' }}>Cultural</option>
                                    <option value="otra" {{ $estudiante->tipo_beca == 'otra' ? 'selected' : '' }}>Otra</option>
                                @else
                                    <option value="ninguna" selected>Ninguna</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-lg me-5 shadow">Actualizar</button>
                            <a href="{{route('estudiantes.index')}}" class="btn btn-secondary btn-lg shadow">Cancelar</a>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const becaSelect = document.getElementById('beca');
            const tipoBecaSelect = document.getElementById('tipo_beca');

            becaSelect.addEventListener('change', function () {
                if (this.value == '1') {
                    // Si se selecciona "Sí" en beca, agregar tipos de beca
                    tipoBecaSelect.innerHTML = `
                        <option value="academica" {{ old('tipo_beca') == 'academica' ? 'selected' : '' }}>Académica</option>
                        <option value="deportiva" {{ old('tipo_beca') == 'deportiva' ? 'selected' : '' }}>Deportiva</option>
                        <option value="cultural" {{ old('tipo_beca') == 'cultural' ? 'selected' : '' }}>Cultural</option>
                        <option value="otra" {{ old('tipo_beca') == 'otra' ? 'selected' : '' }}>Otra</option>
                    `;
                } else {
                    // Si se selecciona "No", el valor predeterminado es "ninguna"
                    tipoBecaSelect.innerHTML = `
                        <option value="ninguna" selected>Ninguna</option>
                    `;
                }
            });
        });
    </script>
@stop
