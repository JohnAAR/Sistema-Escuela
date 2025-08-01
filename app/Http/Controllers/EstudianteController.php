<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estudiantes = Estudiante::all();
        return view('estudiantes.index', compact('estudiantes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('estudiantes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'dni' => 'required|unique:estudiantes|max:13',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:masculino,femenino',
            'grado_actual' => 'required|string|max:50',
            'seccion' => 'nullable|string|max:50',
            'direccion' => 'nullable|string|max:200',
            'telefono_tutor' => 'nullable|string|max:20',
            'correo_tutor' => 'nullable|email|max:100',
            'año_ingreso' => 'required|digits:4',
            'estado_estudiante' => 'required|in:activo,egresado,retirado',
            'alergias' => 'nullable|string',
            'telefono_emergencia' => 'required|string|max:20',
            'nombre_tutor' => 'required|string|max:100',
            'ocupacion_tutor' => 'nullable|string|max:100',
            'relacion_tutor' => 'required|string|max:50',
            'beca' => 'required|boolean',
            'tipo_beca' => 'nullable|string|max:100',
        ]);

        Estudiante::create($request->all());

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante registrado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Estudiante $estudiante)
    {
        return view('estudiantes.edit', compact('estudiante'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Estudiante $estudiante)
    {
        $request->validate([
            'dni' => 'required|max:13|unique:estudiantes,dni,' . $estudiante->id,
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:masculino,femenino',
            'grado_actual' => 'required|string|max:50',
            'seccion' => 'nullable|string|max:50',
            'direccion' => 'nullable|string|max:200',
            'telefono_tutor' => 'nullable|string|max:20',
            'correo_tutor' => 'nullable|email|max:100',
            'año_ingreso' => 'required|digits:4',
            'estado_estudiante' => 'required|in:activo,egresado,retirado',
            'alergias' => 'nullable|string',
            'telefono_emergencia' => 'required|string|max:20',
            'nombre_tutor' => 'required|string|max:100',
            'ocupacion_tutor' => 'nullable|string|max:100',
            'relacion_tutor' => 'required|string|max:50',
            'beca' => 'required|boolean',
            'tipo_beca' => 'nullable|string|max:100',
        ]);

        $estudiante->update($request->all());

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante eliminado exitosamente.');
    }
}
