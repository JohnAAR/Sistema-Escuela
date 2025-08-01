<?php

namespace App\Http\Controllers;

use App\Models\Clases;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class ClasesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clases = Clases::all();
        return view('clases.index', compact('clases'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clases.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_clase' => 'required|string|max:100',
            'grado' => 'required|string|max:50',
            'seccion' => 'nullable|string|max:50',
        ]);

        Clases::create($request->all());

        return redirect()->route('clases.index')->with('success', 'Clase registrada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id, Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $clase = Clases::with(['estudiantes', 'asistencias' => function ($query) use ($startDate, $endDate) {
            if ($startDate) {
                $query->where('fecha', '>=', $startDate);
            }
            if ($endDate) {
                $query->where('fecha', '<=', $endDate);
            }
        }])->findOrFail($id);

        return view('clases.show', compact('clase', 'startDate', 'endDate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Clases $clase)
    {
        return view('clases.edit', compact('clase'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Clases $clase)
    {
        $request->validate([
            'nombre_clase' => 'required|string|max:100',
            'grado' => 'required|string|max:50',
            'seccion' => 'nullable|string|max:50',
        ]);

        $clase->update($request->all());

        return redirect()->route('clases.index')->with('success', 'Clase actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Clases $clase)
    {
        $clase->delete();

        return redirect()->route('clases.index')->with('success', 'Clase eliminada exitosamente.');
    }

    /**
     * Show the form for assigning students to a class.
     */
    public function asignarEstudiantes(Clases $clase)
    {
        $estudiantes = Estudiante::all();
        return view('clases.asignar_estudiantes', compact('clase', 'estudiantes'));
    }

    /**
     * Store the assigned students for a class.
     */
    public function guardarAsignacionEstudiantes(Request $request, Clases $clase)
    {
        $clase->estudiantes()->sync($request->estudiantes);

        return redirect()->route('clases.index')->with('success', 'Estudiantes asignados a la clase exitosamente.');
    }

    /**
     * Remove a student from a class.
     */
    public function removerEstudiante($claseId, $estudianteId)
    {
        // Encontrar la clase
        $clase = Clases::findOrFail($claseId);

        // Remover al estudiante de la clase
        $clase->estudiantes()->detach($estudianteId);

        // Redirigir de vuelta con un mensaje de éxito
        return redirect()->route('clases.edit', $clase->id)->with('success', 'Estudiante removido de la clase exitosamente.');
    }

    
}