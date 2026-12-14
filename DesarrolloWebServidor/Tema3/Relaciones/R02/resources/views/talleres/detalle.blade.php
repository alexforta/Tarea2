<h1>Taller</h1>
<ul>
{{ $taller['nombre'] }} — {{ $taller['precio'] }} 

<a href="{{ route('talleres.formulario', ['id' => $taller['id']]) }}">Solicitar plazas</a>
</ul>