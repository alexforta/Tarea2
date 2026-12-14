<h1>Talleres</h1>
@if (count($talleres) === 0)
<p>No hay talleres.</p>
@else
<ul>
    @foreach ($talleres as $taller)
    <li>
        <a href="{{ route('talleres.detalle', ['id' => $taller['id']]) }}">
            {{ $taller['nombre'] }}
        </a>
    </li>
    @endforeach
</ul>
@endif