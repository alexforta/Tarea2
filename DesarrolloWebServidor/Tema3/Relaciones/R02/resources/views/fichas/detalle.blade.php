<h1>Ficha</h1>
<ul>
{{ $ficha['nombre'] }} — {{ $ficha['estado'] }} 
@if ($ficha['estado'] == 'libre')
    <p>Disponible</p>
@else
    <p>Ocupado</p>
@endif
</ul>