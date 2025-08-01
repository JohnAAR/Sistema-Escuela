<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('notas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('estudiante_id')->constrained()->onDelete('cascade');
        $table->foreignId('clase_id')->constrained()->onDelete('cascade');
        $table->foreignId('maestro_id')->constrained()->onDelete('cascade');
        $table->decimal('nota', 5, 2); // Nota con dos decimales
        $table->string('descripcion')->nullable(); // Comentario opcional
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('notas');
}

};
