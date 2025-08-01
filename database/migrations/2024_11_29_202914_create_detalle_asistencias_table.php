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
    Schema::create('detalle_asistencias', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_asistencia');
        $table->unsignedBigInteger('id_estudiante');
        $table->enum('estado', ['presente', 'ausente', 'tarde']);
        $table->timestamps();

        $table->foreign('id_asistencia')->references('id')->on('asistencias')->onDelete('cascade');
        $table->foreign('id_estudiante')->references('id')->on('estudiantes')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_asistencias');
    }
};
