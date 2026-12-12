<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>@yield('titulo') · Mi centro</title>
</head>

<body>
    <nav><a href="{{ route('actividades.index') }}">Ver actividades</a></nav>
    <hr>
    <main>@yield('contenido')</main>
</body>

</html>