<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CursosController extends Controller
{
    public function index()
    {
        $cursos = [
            ['id' => 1, 'nombre' => 'Programación PHP', 'nivel' => 'Básico'],
            ['id' => 2, 'nombre' => 'Desarrollo con Laravel', 'nivel' => 'Intermedio'],
            ['id' => 3, 'nombre' => 'Ciberseguridad', 'nivel' => 'alto'],
        ];
        // Nombre del archivo que tiene que abrir y la informacionque envia
        return view('cursos.index', ['cursos' => $cursos]);
    }

    public function cursos(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Programación PHP', 'nivel' => 'Básico'],
            ['id' => 2, 'nombre' => 'Desarrollo con Laravel', 'nivel' => 'Intermedio'],
            ['id' => 3, 'nombre' => 'Ciberseguridad', 'nivel' => 'alto'],
        ];
    }

    public function detalle(int $id)
    {
        $cursos = $this->cursos();
        foreach ($cursos as $curso) {
            if ($curso['id'] == $id) {
                // Nombre del archivo que tiene que abrir y la informacionque envia
                return view('cursos.detalle', ['curso' => $curso]);
            }
        }
        abort(404);
    }
}
