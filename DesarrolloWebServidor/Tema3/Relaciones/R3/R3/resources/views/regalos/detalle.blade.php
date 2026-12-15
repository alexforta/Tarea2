@extends('layouts.app')
@section('titulo', 'Detalle')
@section('contenido')
<h1>Regalos</h1>
<ul>
{{ $regalo['nombre'] }} — {{ $regalo['precio'] }} — {{ $regalo['tipo'] }}
<a href="{{ route('regalos.formulario', ['id' => $regalo['id']]) }}">Solicitar presupuesto</a>
</ul>
@endsection