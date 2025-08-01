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
    Schema::create('clase_maestro', function (Blueprint $table) {
        $table->id();
        $table->foreignId('clase_id')->constrained()->onDelete('cascade');
        $table->foreignId('maestro_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('clase_maestro');
}

};
