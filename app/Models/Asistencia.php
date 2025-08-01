<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_clase',
        'id_estudiante',
        'fecha',
        'estado',
    ];
    public function clase()
{
    return $this->belongsTo(Clases::class, 'id_clase');
}

public function estudiante()
{
    return $this->belongsTo(Estudiante::class, 'id_estudiante');
}

public function detalles()
{
    return $this->hasMany(DetalleAsistencia::class, 'id_asistencia');
}


}
