<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PresupuestoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/solicitud-material', [MaterialController::class, 'formulario'])
->name('material.formulario');
Route::post('/solicitud-material', [MaterialController::class, 'guardar'])->name('material.guardar');

Route::get('/presupuesto-entradas', [PresupuestoController::class, 'formulario'])
->name('presupuesto.formulario');
Route::post('/presupuesto-entradas', [PresupuestoController::class, 'guardar'])->name('entradas.guardar');