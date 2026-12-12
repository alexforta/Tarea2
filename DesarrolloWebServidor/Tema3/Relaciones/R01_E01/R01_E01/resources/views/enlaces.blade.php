{{-- Completo aquí la vista del ejercicio. --}}
<ul>
    @foreach ($aulas as $aula)
    <li>
        <a href="{{ route('aulas.detalle', ['id' => $aula['id']]) }}">
            {{ $aula['nombre'] }}
        </a>
    </li>
    @endforeach
</ul>