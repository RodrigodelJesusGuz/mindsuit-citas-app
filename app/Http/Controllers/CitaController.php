<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Alumno;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Incluye el alumno para mostrar su nombre en la lista
        $citas = Cita::with('alumno')->get();
        return view('citas.index', compact('citas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obtiene todos los alumnos para el select en el formulario
        $alumnos = Alumno::all();
        return view('citas.create', compact('alumnos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Valida los datos entrantes
        $data = $request->validate([
            'alumno_id'  => 'required|exists:alumnos,id',
            'fecha_hora' => 'required|date',
            'motivo'     => 'required|string|max:255',
        ]);

        // Crea la cita
        Cita::create($data);

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cita $cita)
    {
        // Muestra detalle de una cita
        return view('citas.show', compact('cita'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cita $cita)
    {
        // Lista de alumnos para el select del formulario de edición
        $alumnos = Alumno::all();
        return view('citas.edit', compact('cita', 'alumnos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cita $cita)
    {
        // Valida datos actualizados
        $data = $request->validate([
            'alumno_id'  => 'required|exists:alumnos,id',
            'fecha_hora' => 'required|date',
            'motivo'     => 'required|string|max:255',
        ]);

        // Actualiza la cita
        $cita->update($data);

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cita $cita)
    {
        // Elimina la cita
        $cita->delete();

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita eliminada correctamente.');
    }
}

