@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-4">Editar Cita</h1>

<form action="{{ route('citas.update', $cita) }}" method="POST">
  @csrf
  @method('PUT')

  @include('citas._form', ['buttonText' => 'Actualizar cita'])
</form>

@endsection
