# Tutorial 01 · Primer proyecto y primeras rutas

**Objetivo.** Voy a instalar un proyecto Laravel y comprobar que una ruta GET devuelve una respuesta. Duración orientativa: 50–60 minutos.

## 1. Compruebo PHP y Composer

Abro una terminal y ejecuto:

```bash
php -v
composer --version
```

Para Laravel 13 utilizo PHP 8.3 o superior. No necesito iniciar Apache ni MySQL para este tutorial.

## 2. Creo la aplicación

```bash
composer create-project laravel/laravel ud3-aula "^13.0" --no-scripts
cd ud3-aula
cp .env.example .env
php artisan key:generate
php artisan serve
```

Antes de probar los formularios, abro `.env` y configuro `SESSION_DRIVER=file`, `CACHE_STORE=file` y `QUEUE_CONNECTION=sync`. Así Laravel guarda las sesiones en archivos y no necesita las tablas que utiliza por defecto. En PowerShell puedo usar `Copy-Item .env.example .env`.

Abro `http://127.0.0.1:8000`. Mantengo esa terminal abierta. Si el servidor ya utiliza ese puerto, ejecuto `php artisan serve --port=8001` y abro la nueva dirección.

## 3. Defino una ruta GET

Abro `routes/web.php`. Mantengo la importación de `Route` y añado:

```php
Route::get('/saludo', function () {
    return 'Hola desde mi primera ruta';
});
```

Entro en `/saludo`. Compruebo que la URL se resuelve sin crear un archivo `saludo.php`.

## 4. Compruebo el listado de rutas

En otra terminal, dentro del proyecto, ejecuto:

```bash
php artisan route:list
```

Localizo `/saludo` y compruebo que acepta GET. Después añado `/estado`, que devolverá el texto `Aplicación preparada`, y vuelvo a comprobarlo.

## 5. Entiendo el recorrido

Escribo en mi cuaderno qué ocurre entre introducir `/saludo` en el navegador y recibir el texto. Identifico el navegador, la ruta y la respuesta HTTP.

## Comprobación final

- `/saludo` devuelve el texto esperado.
- `/estado` devuelve `Aplicación preparada`.
- `php artisan route:list` muestra ambas rutas.
- No he creado páginas PHP independientes para cada dirección.
