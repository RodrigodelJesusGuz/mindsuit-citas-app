@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-4">Crear Cita</h1>

<form action="{{ route('citas.store') }}" method="POST">
  @csrf

  @include('citas._form', ['buttonText' => 'Guardar cita'])
</form>

@endsection
