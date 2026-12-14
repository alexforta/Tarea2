<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FichaController extends Controller
{
    public function index()
    {
        $fichas =  [
            ['id' => 1, 'nombre' => 'Portátil', 'estado' => 'libre'],
            ['id' => 2, 'nombre' => 'Proyector', 'estado' => 'ocupado'],
            ['id' => 3, 'nombre' => 'Tablet', 'estado' => 'libre'],
            ['id' => 4, 'nombre' => 'Monitor', 'estado' => 'ocupado'],
            ['id' => 5, 'nombre' => 'Impresora', 'estado' => 'libre'],
        ];
        return view('fichas.index', ['fichas' => $fichas]);
    }
    public function fichas():array
    {
        return [
            ['id' => 1, 'nombre' => 'Portátil', 'estado' => 'libre'],
            ['id' => 2, 'nombre' => 'Proyector', 'estado' => 'ocupado'],
            ['id' => 3, 'nombre' => 'Tablet', 'estado' => 'libre'],
            ['id' => 4, 'nombre' => 'Monitor', 'estado' => 'ocupado'],
            ['id' => 5, 'nombre' => 'Impresora', 'estado' => 'libre'],
        ];
    }
    public function detalle(int $id)
    {
        $fichas = $this->fichas();
        foreach ($fichas as $ficha) {
            if ($ficha['id'] == $id) {
                // Nombre del archivo que tiene que abrir y la informacionque envia
                return view('fichas.detalle', ['ficha' => $ficha]);
            }
        }
        abort(404);
    }
}
