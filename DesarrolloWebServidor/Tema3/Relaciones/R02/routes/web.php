<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/solicitud-material', [MaterialController::class, 'formulario'])
->name('material.formulario');
Route::post('/solicitud-material', [MaterialController::class, 'guardar'])->name('material.guardar');