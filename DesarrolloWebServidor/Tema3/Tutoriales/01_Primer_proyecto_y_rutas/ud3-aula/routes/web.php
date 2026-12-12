<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TallerController;
use App\Http\Controllers\InscripcionController;
use App\Datos\Catalogo;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/saludo', function () {
return 'Hola desde mi primera ruta';
});
Route::get('/estado', function () {
return 'Aplicacion preparada';
});
Route::get('/saludar/{nombre}', function (string $nombre) {
return 'Hola, ' . $nombre;
})->name('saludar');
Route::get('/documento/{id}', function (int $id) {
return 'Ficha número ' . $id;
})->whereNumber('id')->name('ficha');

Route::get('/enlaces', function () {
return view('enlaces');
});

Route::get('/talleres', [TallerController::class, 'index'])
->name('talleres.index');

Route::get('/talleres/{id}', [TallerController::class, 'detalle'])
// Nombre de la ruta
->name('talleres.detalle');

Route::get('/inscripcion', [InscripcionController::class, 'formulario'])
->name('inscripcion.formulario');

Route::post('/inscripcion', [InscripcionController::class, 'guardar'])
->name('inscripcion.guardar');  
///
Route::get('/talleres', [InscripcionController::class, 'todos'])
->name('todos');

Route::get('/talleres/{id}', [InscripcionController::class, 'todos'])
->name('todos');

Route::get('/talleres/{id}/inscripcion', [InscripcionController::class, 'todos'])
->name('todos');

Route::post('/talleres/{id}/inscripcion', [InscripcionController::class, 'guardar'])
->name('catalogo.guardar');