<?php
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('enlaces'));
Route::get('/saludar/{nombre}', function (string $nombre) {
    return 'Hola, ' . $nombre;
})->name('saludar');
Route::get('/documento/{id}', function (int $id) {
    return 'Ficha número ' . $id;
})->whereNumber('id')->name('ficha');
Route::get('/enlaces', fn () => view('enlaces'));
