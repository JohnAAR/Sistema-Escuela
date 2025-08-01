<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $fillable = [
        'dni',
        'nombre',
        'apellido',
        'fecha_nacimiento',
        'genero',
        'grado_actual',
        'seccion',
        'direccion',
        'telefono_tutor',
        'correo_tutor',
        'telefono_emergencia',
        'nombre_tutor',
        'ocupacion_tutor',
        'relacion_tutor',
        'año_ingreso',
        'estado_estudiante',
        'beca',
        'tipo_beca',
    ];

    public function clases()
    {
        return $this->belongsToMany(Clases::class, 'asignacion_estudiante', 'id_estudiante', 'id_clase');
    }
    
    public function asistencias()
{
    return $this->hasMany(Asistencia::class, 'id_estudiante');
}


}
