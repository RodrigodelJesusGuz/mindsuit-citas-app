{{-- resources/views/citas/show.blade.php --}}
@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-4">Detalle de Cita</h1>

<div class="bg-white shadow rounded p-4 mb-6">
  <ul class="space-y-3">
    <li>
      <strong>Alumno:</strong>
      {{ $cita->alumno->nombre }}
    </li>
    <li>
      <strong>Fecha y hora:</strong>
      {{ $cita->fecha_hora->format('d/m/Y H:i') }}
    </li>
    <li>
      <strong>Motivo:</strong>
      {{ $cita->motivo }}
    </li>
  </ul>
</div>

<a
  href="{{ route('citas.index') }}"
  class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded"
>
  ← Volver al listado
</a>

@endsection
