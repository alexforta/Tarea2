# Tutorial 02 · Parámetros y rutas con nombre

**Objetivo.** Voy a recibir información de la URL, limitar el formato de un parámetro y construir enlaces usando nombres de rutas.

## 1. Recibo un parámetro

En `routes/web.php` incorporo:

```php
Route::get('/saludar/{nombre}', function (string $nombre) {
    return 'Hola, ' . $nombre;
})->name('saludar');
```

Compruebo `/saludar/Maria` y `/saludar/Pedro`. El texto entre llaves es una parte variable de la URL.

## 2. Creo un parámetro numérico

```php
Route::get('/ficha/{id}', function (int $id) {
    return 'Ficha número ' . $id;
})->whereNumber('id')->name('ficha');
```

Pruebo `/ficha/4` y `/ficha/hola`. La segunda dirección no debe coincidir con la ruta porque exige un número.

## 3. Construyo enlaces mediante el nombre

Para practicar `route()` creo una vista `resources/views/enlaces.blade.php`:

```blade
<h1>Enlaces de prueba</h1>
<a href="{{ route('saludar', ['nombre' => 'Alba']) }}">Saludar</a>
<a href="{{ route('ficha', ['id' => 7]) }}">Ficha 7</a>
```

En `routes/web.php` añado:

```php
Route::get('/enlaces', function () {
    return view('enlaces');
});
```

Al abrir `/enlaces`, compruebo las direcciones generadas.

## 4. Pruebo el cambio de URL

Cambio `/ficha/{id}` por `/documento/{id}` sin cambiar `->name('ficha')`. Compruebo que el enlace de la vista sigue funcionando sin modificarlo.

## Comprobación final

- Identifico un parámetro entre llaves.
- Distingo la ruta física del nombre usado por `route()`.
- Entiendo por qué `whereNumber('id')` produce un 404 para texto.
