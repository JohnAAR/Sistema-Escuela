<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    
    use HasFactory;

    protected $fillable = [
        'estudiante_id', 
        'clase_id',      
        'maestro_id',    
        'nota',          
        'descripcion'
    ];

    // Nota.php
public function estudiante()
{
    return $this->belongsTo(Estudiante::class);
}

public function clase()
{
    return $this->belongsTo(Clases::class);
}

public function maestro()
{
    return $this->belongsTo(Maestro::class);
}

}
