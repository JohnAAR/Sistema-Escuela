<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleAsistencia extends Model
{
    public function asistencia()
{
    return $this->belongsTo(Asistencia::class, 'id_asistencia');
}

public function estudiante()
{
    return $this->belongsTo(Estudiante::class, 'id_estudiante');
}

}
