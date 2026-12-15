@extends('layouts.app')
@section('titulo', 'Formulario')
@section('contenido')
<h1>Solicitud: {{ $regalo['nombre'] }} - {{ $regalo['precio'] }}</h1>
<form action="{{ route('regalos.guardar', ['id' => $regalo['id']]) }}" method="post">
    @csrf
    <label>Nombre <input name="nombre" value="{{ old('nombre') }}"></label>
    @error('nombre')
    <p class="error">{{ $message }}</p> @enderror
    <label>Cantidad <input type="number" name="cantidad" value="{{ old('cantidad', 1) }}"></label>
    @error('cantidad')
    <p class="error">{{ $message }}</p> @enderror
    <p>Envoltorio:</p>
    <select name="envoltorio">
        <option value="clasico">clasico</option>
        <option value="navideno">navideño</option>
    </select>
    @error('envoltorio')
        <p>{{ $message }}</p>
    @enderror
    <button type="submit">Solicitar</button>
</form>
@endsection