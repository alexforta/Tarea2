# Archivos base

Voy a crear un proyecto vacío con `composer create-project laravel/laravel mi-ejercicio "^13.0" --no-scripts` y copiaré sobre él estos archivos. Completaré los apartados indicados. Copiaré `.env.example` a `.env` y ajustaré `SESSION_DRIVER=file`, `CACHE_STORE=file` y `QUEUE_CONNECTION=sync` antes de generar la clave con `php artisan key:generate`. Utilizaré `php artisan route:list` y `php artisan serve` para comprobar el trabajo.
