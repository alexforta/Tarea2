@extends('layouts.app')
@section('titulo', 'Actividades')
@section('contenido')
<h1>Actividades</h1>
@if (count($actividades) === 0)
<p>No hay actividades.</p>
@else
<ul>
    @foreach ($actividades as $actividad)
    <li>
        {{ $actividad['titulo'] }} — {{ $actividad['hora'] }} capacidad
    </li>
    @endforeach
</ul>
@endif
@endsection