
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\ActividadesController;
use App\Http\Controllers\CursosController;

// Defino las rutas GET y, cuando proceda, POST del ejercicio.

Route::get('/saludar/{nombre}', function (string $nombre) {
return 'Hola, ' . $nombre;
})->name('saludar');

Route::get('/carnet/{numero}', function (int $numero) {
return 'Ficha número ' . $numero;
})->whereNumber('numero')->name('carnet');

Route::get('/aulas', [AulaController::class, 'index'])
->name('aulas.index');

Route::get('/aulas/{id}', [AulaController::class, 'detalle'])
->name('aulas.detalle');

Route::get('/actividades', [ActividadesController::class, 'index'])
->name('actividades.index');

//Funcion a la que llama
Route::get('/cursos', [CursosController::class, 'index'])
// Nombre de la ruta
->name('cursos.index');


Route::get('/cursos/{id}', [CursosController::class, 'detalle'])
->name('cursos.detalle');