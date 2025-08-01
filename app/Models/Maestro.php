<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maestro extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'telefono',
        'direccion',
        'especialidad',
    ];

    // Maestro.php
public function clases()
{
    return $this->belongsToMany(Clases::class, 'clase_maestro', 'maestro_id', 'clase_id');
}

}
