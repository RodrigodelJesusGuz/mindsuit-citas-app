@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-4">Citas</h1>

<a
  href="{{ route('citas.create') }}"
  class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block"
>
  Crear nueva cita
</a>

@if(session('success'))
  <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
    {{ session('success') }}
  </div>
@endif

<table class="w-full border-collapse">
  <thead>
    <tr class="bg-gray-200">
      <th class="border px-4 py-2">Alumno</th>
      <th class="border px-4 py-2">Fecha y hora</th>
      <th class="border px-4 py-2">Motivo</th>
      <th class="border px-4 py-2">Acciones</th>
    </tr>
  </thead>
  <tbody>
    @forelse($citas as $cita)
      <tr>
        <td class="border px-4 py-2">{{ $cita->alumno->nombre }}</td>
        <td class="border px-4 py-2">{{ $cita->fecha_hora->format('d/m/Y H:i') }}</td>
        <td class="border px-4 py-2">{{ $cita->motivo }}</td>
        <td class="border px-4 py-2 space-x-2">
          <a
            href="{{ route('citas.show', $cita) }}"
            class="text-blue-600 hover:underline"
          >
            Ver
          </a>
          <a
            href="{{ route('citas.edit', $cita) }}"
            class="text-yellow-600 hover:underline"
          >
            Editar
          </a>
          <form
            action="{{ route('citas.destroy', $cita) }}"
            method="POST"
            class="inline"
          >
            @csrf
            @method('DELETE')
            <button
              type="submit"
              class="text-red-600 hover:underline"
              onclick="return confirm('¿Eliminar esta cita?')"
            >
              Eliminar
            </button>
          </form>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="4" class="border px-4 py-2 text-center">
          No hay citas registradas.
        </td>
      </tr>
    @endforelse
  </tbody>
</table>

@endsection
