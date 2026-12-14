<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\FichaController;
use App\Http\Controllers\TallerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/solicitud-material', [MaterialController::class, 'formulario'])
->name('material.formulario');
Route::post('/solicitud-material', [MaterialController::class, 'guardar'])->name('material.guardar');

Route::get('/presupuesto-entradas', [PresupuestoController::class, 'formulario'])
->name('presupuesto.formulario');
Route::post('/presupuesto-entradas', [PresupuestoController::class, 'guardar'])->name('entradas.guardar');

Route::get('/materiales', [FichaController::class, 'index'])
->name('materiales.index');
Route::get('/materiales/{id}', [FichaController::class, 'detalle'])
->name('materiales.detalle');

Route::get('/talleres', [TallerController::class, 'index'])
->name('talleres.index');
Route::get('/talleres/{id}', [TallerController::class, 'detalle'])
->name('talleres.detalle');
Route::get('/talleres/{id}/solicitar', [TallerController::class, 'formulario'])->whereNumber('id')->name('talleres.formulario');
Route::post('/talleres/{id}/solicitar', [TallerController::class, 'guardar'])->whereNumber('id')->name('talleres.guardar');