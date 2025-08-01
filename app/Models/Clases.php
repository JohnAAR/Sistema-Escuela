<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clases extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_clase',
        'grado',
        'seccion',
    ];

    /**
     * Relación muchos a muchos con estudiantes.
     */
    public function estudiantes()
{
    return $this->belongsToMany(Estudiante::class, 'asignacion_estudiante', 'id_clase', 'id_estudiante');
}

public function asistencias()
{
    return $this->hasMany(Asistencia::class, 'id_clase');
}

// Clase.php
public function maestros()
{
    return $this->belongsToMany(Maestro::class, 'clase_maestro', 'clase_id', 'maestro_id');
}





    
}


