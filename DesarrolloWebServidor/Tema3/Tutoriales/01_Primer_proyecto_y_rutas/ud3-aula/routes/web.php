<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TallerController;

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
return 'documento número ' . $id;
})->whereNumber('id')->name('ficha');

Route::get('/enlaces', function () {
return view('enlaces');
});

Route::get('/talleres', function () {
return view('enlaces');
});

Route::get('/talleres', [TallerController::class, 'index'])
->name('talleres.index');