@extends('adminlte::page')

@section('title', 'Historial de Asistencia')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-sm rounded">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Historial de Asistencia - {{ $clase->nombre_clase }}</h3>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('clases.show', $clase->id) }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="start_date" class="form-label"><strong>Desde</strong></label>
                                <input type="text" id="start_date" name="start_date" class="form-control datepicker" placeholder="Seleccione la fecha de inicio" value="{{ $startDate }}">
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label"><strong>Hasta</strong></label>
                                <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="Seleccione la fecha de fin" value="{{ $endDate }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search"></i> Filtrar</button>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive mt-4">
                        <table class="table table-hover table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Estudiante</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($clase->asistencias && count($clase->asistencias) > 0)
                                    @foreach($clase->asistencias as $asistencia)
                                        <tr>
                                            <td>{{ $asistencia->fecha }}</td>
                                            <td>{{ $asistencia->estudiante->nombre }} {{ $asistencia->estudiante->apellido }}</td>
                                            <td>{{ ucfirst($asistencia->estado) }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="3" class="text-center">No hay registros de asistencia disponibles.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('clases.index') }}" class="btn btn-secondary btn-lg shadow"><i class="fas fa-arrow-left"></i> Volver al Listado de Clases</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <script>
        $(document).ready(function() {
            $('.datepicker').datepicker({
                format: 'yyyy-mm-dd',
                todayHighlight: true,
                autoclose: true
            });
        });
    </script>
@stop
