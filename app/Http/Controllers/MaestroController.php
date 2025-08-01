<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Maestro;
use App\Mail\PasswordMail;
use App\Models\Clases;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class MaestroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $maestros = Maestro::paginate(10);
        return view('maestros.index', compact('maestros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('maestros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:maestros',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'especialidad' => 'nullable|string|max:100',
        ]);

        // Crear el maestro
        $maestro = Maestro::create($request->all());

        // Crear el usuario correspondiente con rol de maestro
        $password = Str::random(8); // Contraseña temporal aleatoria
        $user = User::create([
            'name' => $request->nombre . ' ' . $request->apellido,
            'email' => $request->email,
            'password' => Hash::make($password),
            'rol' => 'maestro', // Valor por defecto 'maestro'
        ]);

        // Enviar el correo con la contraseña al nuevo maestro
        Mail::to($request->email)->send(new PasswordMail($user->name, $password));

        return redirect()->route('maestros.index')->with('success', 'Maestro registrado exitosamente y correo enviado.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Maestro $maestro)
    {
        return view('maestros.edit', compact('maestro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Maestro $maestro)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $maestro->user_id,
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'especialidad' => 'nullable|string|max:100',
        ]);

        // Actualizar el maestro
        $maestro->update($request->all());

        // Actualizar el usuario correspondiente
        $user = User::find($maestro->user_id);
        if ($user) {
            $user->update([
                'name' => $request->nombre . ' ' . $request->apellido,
                'email' => $request->email,
            ]);
        }

        return redirect()->route('maestros.index')->with('success', 'Maestro actualizado exitosamente.');
    }

    /**
     * Asignar clases a un maestro.
     */
    public function asignarClases(Maestro $maestro)
    {
        $clases = Clases::all();
        return view('maestros.asignar_clases', compact('maestro', 'clases'));
    }

    public function guardarAsignacionClases(Request $request, Maestro $maestro)
    {
        $request->validate([
            'clases' => 'required|array',
        ]);

        $maestro->clases()->sync($request->clases);

        return redirect()->route('maestros.index')->with('success', 'Clases asignadas exitosamente al maestro.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Maestro $maestro)
    {
        // Eliminar el maestro y el usuario correspondiente de forma permanente
        $user = User::find($maestro->user_id);
        if ($user) {
            $user->forceDelete(); // Eliminación permanente
        }

        $maestro->forceDelete(); // Eliminación permanente

        return redirect()->route('maestros.index')->with('success', 'Maestro eliminado exitosamente.');
    }
}

