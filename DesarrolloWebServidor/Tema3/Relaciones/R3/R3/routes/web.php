<?php

// SESSION_DRIVER=database
// CACHE_STORE=database
// QUEUE_CONNECTION=database

// php artisan make:controller RegalosController 

// composer create-project laravel/laravel ud3-aula "^13.0" --no-scripts
// cd ud3-aula
// cp .env.example .env
// php artisan key:generate
// php artisan serve


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegalosController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/regalos', [RegalosController::class, 'index'])
->name('regalos.index');
Route::get('/regalos/{id}', [RegalosController::class, 'detalle'])
->name('regalos.detalle');
Route::get('/regalos/{id}/solicitar', [RegalosController::class, 'formulario'])->whereNumber('id')->name('regalos.formulario');
Route::post('/regalos/{id}/solicitar', [RegalosController::class, 'guardar'])->whereNumber('id')->name('regalos.guardar');