<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Importación agregada para Auth
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\ClasesController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\MaestroController;
use App\Http\Controllers\NotaController;


Route::get('/', function () {
    return view('auth.login'); // Cambié 'welcome' por 'auth.login' para que muestre la vista de login
});

Auth::routes(); // Genera las rutas de autenticación automáticamente

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');
Route::resource('estudiantes', EstudianteController::class);
Route::resource('clases', ClasesController::class);
Route::resource('asistencias', AsistenciaController::class);
Route::resource('maestros', MaestroController::class);
Route::resource('notas', NotaController::class);






// Ruta para asignar estudiantes a una clase
Route::get('clases/{clase}/asignar', [ClasesController::class, 'asignarEstudiantes'])->name('clases.asignarEstudiantes');
Route::post('clases/{clase}/asignar', [ClasesController::class, 'guardarAsignacionEstudiantes'])->name('clases.guardarAsignacionEstudiantes');
Route::delete('clases/{clase}/remover-estudiante/{estudiante}', [ClasesController::class, 'removerEstudiante'])->name('clases.removerEstudiante');

Route::get('clases/{clase}/asistencia', [AsistenciaController::class, 'registrarAsistencia'])->name('asistencias.registrar');
Route::post('asistencias', [AsistenciaController::class, 'store'])->name('asistencias.store');
Route::resource('maestros', MaestroController::class);

Route::get('maestros/{maestro}/asignar', [MaestroController::class, 'asignarClases'])->name('maestros.asignarClases');
Route::post('maestros/{maestro}/asignar', [MaestroController::class, 'guardarAsignacionClases'])->name('maestros.guardarAsignacionClases');

// En routes/web.php
Route::get('/obtener-maestro/{clase_id}', [NotaController::class, 'obtenerMaestro'])->name('obtener.maestro');


