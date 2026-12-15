@extends('layouts.app')
@section('titulo', 'Confirmacion')
@section('contenido')
<h1>Solicitud recibida</h1>
<p>Cliente: {{ $nombre }}.</p>
<p>Lote: {{ $lote }}.</p>
<p>Cantidad: {{ $cantidad }}.</p>
<p>Envoltorio: {{ $envoltorio }}.</p>
<p>Precio del producto: {{ $precioRegalo }}.</p>
<p>Importe total: {{ $total }} €</p>
<a href="{{ route('regalos.index') }}">Volver al catalogo</a>
@endsection