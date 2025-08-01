@extends('adminlte::page')

@section('title', 'Ox-Be Estudiantes')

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
                                <strong>Registrar nuevo estudiante</strong>
                            </small>
                        </div>
                    </div>
                    <form action="{{route('estudiantes.store')}}" enctype="multipart/form-data" method="POST">
                    @csrf
                    <div class="row text-center text fst-italic mt-2">
                        <!-- Datos del Estudiante -->
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>DNI</strong></label>
                            <input type="text" name="dni" class="form-control" placeholder="Agregar el DNI" maxlength="13" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Nombre</strong></label>
                            <input type="text" name="nombre" class="form-control" placeholder="Agregar nombre" maxlength="100" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Apellido</strong></label>
                            <input type="text" name="apellido" class="form-control" placeholder="Agregar apellido" maxlength="100" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Fecha de Nacimiento</strong></label>
                            <input type="date" name="fecha_nacimiento" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Género</strong></label>
                            <select name="genero" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="masculino">Masculino</option>
                                <option value="femenino">Femenino</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Grado Actual</strong></label>
                            <input type="text" name="grado_actual" class="form-control" placeholder="Agregar grado actual" maxlength="50" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Sección</strong></label>
                            <input type="text" name="seccion" class="form-control" placeholder="Agregar sección" maxlength="50" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Dirección</strong></label>
                            <input type="text" name="direccion" class="form-control" placeholder="Agregar dirección" maxlength="200" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Teléfono del Tutor</strong></label>
                            <input type="text" name="telefono_tutor" class="form-control" placeholder="Agregar teléfono del tutor" maxlength="20" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Correo del Tutor</strong></label>
                            <input type="email" name="correo_tutor" class="form-control" placeholder="Agregar correo del tutor" maxlength="100" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Teléfono de Emergencia</strong></label>
                            <input type="text" name="telefono_emergencia" class="form-control" placeholder="Agregar teléfono de emergencia" maxlength="20" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Nombre del Tutor</strong></label>
                            <input type="text" name="nombre_tutor" class="form-control" placeholder="Agregar nombre del tutor" maxlength="100" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Ocupación del Tutor</strong></label>
                            <input type="text" name="ocupacion_tutor" class="form-control" placeholder="Agregar ocupación del tutor" maxlength="100" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Relación con el Tutor</strong></label>
                            <input type="text" name="relacion_tutor" class="form-control" placeholder="Agregar relación con el tutor" maxlength="50" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Año de Ingreso</strong></label>
                            <input type="number" name="año_ingreso" class="form-control" value="{{ date('Y') }}" readonly>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Estado del Estudiante</strong></label>
                            <select name="estado_estudiante" class="form-control" required>
                                <option value="activo" selected>Activo</option>
                                <option value="egresado">Egresado</option>
                                <option value="retirado">Retirado</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Beca</strong></label>
                            <select name="beca" id="beca" class="form-control" required>
                                <option value="0">No</option>
                                <option value="1">Sí</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for=""><strong>Tipo de Beca</strong></label>
                            <select name="tipo_beca" id="tipo_beca" class="form-control" autocomplete="off">
                                <option value="ninguna" selected>Ninguna</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-lg me-5 shadow">Registrar</button>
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
                        <option value="academica">Académica</option>
                        <option value="deportiva">Deportiva</option>
                        <option value="cultural">Cultural</option>
                        <option value="otra">Otra</option>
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
