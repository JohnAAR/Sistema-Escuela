<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();
            $table->string('dni')->unique();
            $table->string('nombre');
            $table->string('apellido');
            $table->date('fecha_nacimiento');
            $table->enum('genero', ['masculino', 'femenino']);
            $table->string('grado_actual');
            $table->string('seccion')->nullable();
            $table->string('direccion')->nullable();
            $table->string('telefono_tutor')->nullable();
            $table->string('correo_tutor')->nullable();
            $table->year('año_ingreso')->default(date('Y'));
            $table->enum('estado_estudiante', ['activo', 'egresado', 'retirado'])->default('activo');
            $table->text('alergias')->nullable();
            $table->string('telefono_emergencia');
            $table->string('nombre_tutor');
            $table->string('ocupacion_tutor')->nullable();
            $table->string('relacion_tutor');
            $table->boolean('beca')->default(false);
            $table->string('tipo_beca')->default('ninguna');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
