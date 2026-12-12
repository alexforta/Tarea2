<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AulaController extends Controller
{
    public function aulas(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Aula de Informática', 'capacidad' => 30],
            ['id' => 2, 'nombre' => 'Aula de Matemáticas', 'capacidad' => 25],
            ['id' => 3, 'nombre' => 'Aula de Inglés', 'capacidad' => 20],
        ];
    }

    public function index()
    {
        $aulas = $this->aulas();
        return view('enlaces', ['aulas' => $aulas]);
    }

    public function detalle(int $id)
    {
        $aulas = $this->aulas();
        foreach ($aulas as $aula) {
            if ($aula['id'] == $id) {
                // Nombre del archivo que tiene que abrir y la informacionque envia
                return view('aulas.detalle', ['aula' => $aula]);
            }
        }
        abort(404);
    }
}
