<?php

namespace App\Http\Controllers;

use App\Models\Clases;
use App\Models\Estudiante;
use App\Models\Maestro;
use App\Models\Nota;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notas = Nota::with(['estudiante', 'clase', 'maestro'])->paginate(10);
        return view('notas.index', compact('notas'));
    }

    public function create()
    {
        $estudiantes = Estudiante::all();
        $clases = Clases::all();
        $maestros = Maestro::all();
        return view('notas.create', compact('estudiantes', 'clases', 'maestros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'clase_id' => 'required|exists:clases,id',
            'maestro_id' => 'required|exists:maestros,id',
            'nota' => 'required|numeric|min:0|max:100',
            'descripcion' => 'nullable|string|max:255',
        ]);

        Nota::create($request->all());

        return redirect()->route('notas.index')->with('success', 'Nota registrada exitosamente.');
    }

    public function edit(Nota $nota)
    {
        $estudiantes = Estudiante::all();
        $clases = Clases::all();
        $maestros = Maestro::all();
        return view('notas.edit', compact('nota', 'estudiantes', 'clases', 'maestros'));
    }

    public function update(Request $request, Nota $nota)
    {
        $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'clase_id' => 'required|exists:clases,id',
            'maestro_id' => 'required|exists:maestros,id',
            'nota' => 'required|numeric|min:0|max:100',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $nota->update($request->all());

        return redirect()->route('notas.index')->with('success', 'Nota actualizada exitosamente.');
    }

    

    public function destroy(Nota $nota)
    {
        $nota->delete();
        return redirect()->route('notas.index')->with('success', 'Nota eliminada exitosamente.');
    }
}
