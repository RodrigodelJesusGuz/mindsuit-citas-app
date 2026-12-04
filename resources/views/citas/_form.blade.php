{{-- resources/views/citas/_form.blade.php --}}

<div class="mb-4">
  <label for="alumno_id" class="block text-gray-700 mb-1">Alumno</label>
  <select
    id="alumno_id"
    name="alumno_id"
    class="w-full border rounded px-3 py-2"
  >
    <option value="" disabled selected>Selecciona un alumno</option>
    @foreach($alumnos as $alumno)
      <option
        value="{{ $alumno->id }}"
        {{ old('alumno_id', $cita->alumno_id ?? '') == $alumno->id ? 'selected' : '' }}
      >
        {{ $alumno->nombre }}
      </option>
    @endforeach
  </select>
  @error('alumno_id')
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
  @enderror
</div>

<div class="mb-4">
  <label for="fecha_hora" class="block text-gray-700 mb-1">Fecha y hora</label>
  <input
    id="fecha_hora"
    type="datetime-local"
    name="fecha_hora"
    value="{{ old('fecha_hora', isset($cita) ? $cita->fecha_hora->format('Y-m-d\TH:i') : '') }}"
    class="w-full border rounded px-3 py-2"
  >
  @error('fecha_hora')
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
  @enderror
</div>

<div class="mb-4">
  <label for="motivo" class="block text-gray-700 mb-1">Motivo</label>
  <input
    id="motivo"
    type="text"
    name="motivo"
    value="{{ old('motivo', $cita->motivo ?? '') }}"
    placeholder="Descripción breve"
    class="w-full border rounded px-3 py-2"
  >
  @error('motivo')
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
  @enderror
</div>

<div class="mt-6">
  <button
    type="submit"
    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded"
  >
    {{ $buttonText }}
  </button>
</div>
