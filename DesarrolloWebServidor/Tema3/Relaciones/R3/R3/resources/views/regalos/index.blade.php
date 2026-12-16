@extends('layouts.app')
@section('titulo', 'Regalos')
@section('contenido')
<h1>Regalos</h1>
@if (count($regalos) === 0)
<p>No hay regalos.</p>
@else
<ul>
    @foreach ($regalos as $regalo)
    <li>
        <a href="{{ route('regalos.detalle', ['id' => $regalo['id']]) }}">
            {{ $regalo['nombre'] }} </a>- {{ $regalo['precio'] }}
        @if ($regalo['tipo'] == 'especial')
            <p>Edicion especial</p>
        @endif
    </li>
    @endforeach
</ul>
@endif
@endsection