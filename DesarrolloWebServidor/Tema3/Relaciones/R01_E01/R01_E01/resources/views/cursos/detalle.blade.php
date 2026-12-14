 <h1>Cursos</h1>
<ul>
{{ $curso['nombre'] }} — {{ $curso['nivel'] }} plazas
@if ($curso['nivel'] == 'alto')
    <p>Avanzado</p>
@endif
</ul>