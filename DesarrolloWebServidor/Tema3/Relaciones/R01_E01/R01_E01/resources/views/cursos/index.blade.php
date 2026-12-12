@extends('layouts.app')
@section('titulo', 'Talleres')
@section('contenido')
<h1>cursos</h1>
@if (count($cursos) === 0)
<p>No hay talleres.</p>
@else
<ul>
    @foreach ($cursos as $curso)
    <li>
        <a href="{{ route('cursos.detalle', ['id' => $curso['id']]) }}">
            {{ $curso['nombre'] }}
        </a>
    </li>
    @endforeach
</ul>
@endif
@endsection