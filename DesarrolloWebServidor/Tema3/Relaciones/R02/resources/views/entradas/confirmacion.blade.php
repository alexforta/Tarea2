<h1>Solicitud recibida</h1>
<p>{{ $datos['cantidad'] }} cantidad </p>

@if ($datos['entrada'] == 'general')
    <p>La entrada general son 8€</p>
    @php
        $precio = 8;
    @endphp
@else
    <p>La entrada reducida son 5€</p>
    @php
        $precio = 5;
    @endphp
@endif

@php
    $total = $precio * $datos['cantidad'];
@endphp

<p>{{ $total }} Total precio entradas</p>
<a href="{{ route('presupuesto.formulario') }}">Volver</a>