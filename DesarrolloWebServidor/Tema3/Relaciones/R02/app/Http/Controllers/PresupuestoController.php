<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PresupuestoController extends Controller
{
    public function formulario()
    {
        return view('entradas.formulario');
    }

    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'entrada' => 'required|in:general,reducida',
            'cantidad' => 'required|integer|min:1|max:5',
        ]);
        return view('entradas.confirmacion', ['datos' => $datos]);
    }
}
