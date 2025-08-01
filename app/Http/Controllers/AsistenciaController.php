<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Clases;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_clase' => 'required|exists:clases,id',
            'fecha' => 'required|date',
            'estado' => 'required|array',
        ]);

        foreach ($request->estado as $estudianteId => $estado) {
            Asistencia::updateOrCreate(
                [
                    'id_clase' => $request->id_clase,
                    'id_estudiante' => $estudianteId,
                    'fecha' => $request->fecha,
                ],
                [
                    'estado' => $estado,
                ]
            );
        }

        return redirect()->route('clases.index', $request->id_clase)->with('success', 'Asistencia registrada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Asistencia $asistencia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Asistencia $asistencia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asistencia $asistencia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asistencia $asistencia)
    {
        //
    }

    /**
     * Show the form for registering attendance for a specific class.
     */
    public function registrarAsistencia($claseId)
    {
        $clase = Clases::with('estudiantes')->findOrFail($claseId);
        return view('asistencias.registrar', compact('clase'));
    }
}
