<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtiene todos los alumnos y los pasa a la vista
        $alumnos = Alumno::all();
        return view('alumnos.index', compact('alumnos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Muestra el formulario de creación
        return view('alumnos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Valida los datos entrantes
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'email'  => 'required|email|unique:alumnos,email',
        ]);

        // Crea un nuevo alumno
        Alumno::create($data);

        // Redirige al listado con mensaje de éxito
        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alumno $alumno)
    {
        // Muestra detalle de un solo alumno
        return view('alumnos.show', compact('alumno'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alumno $alumno)
    {
        // Muestra formulario para editar
        return view('alumnos.edit', compact('alumno'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alumno $alumno)
    {
        // Valida datos actualizados
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'email'  => 'required|email|unique:alumnos,email,' . $alumno->id,
        ]);

        // Actualiza el alumno
        $alumno->update($data);

        // Redirige con mensaje de éxito
        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alumno $alumno)
    {
        // Elimina el alumno y sus posibles relaciones (cascade)
        $alumno->delete();

        // Redirige con mensaje de éxito
        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno eliminado correctamente.');
    }
}

