<h1>Materiales</h1>
@if (count($fichas) === 0)
<p>No hay materiales.</p>
@else
<ul>
    @foreach ($fichas as $ficha)
    <li>
        <a href="{{ route('materiales.detalle', ['id' => $ficha['id']]) }}">
            {{ $ficha['nombre'] }}
        </a>
    </li>
    @endforeach
</ul>
@endif