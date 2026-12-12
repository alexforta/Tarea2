<?php

namespace App\Http\Controllers;

class TallerController extends Controller
{
    public function index()
    {
        $talleres = [
            ['id' => 1, 'nombre' => 'Fotografía', 'plazas' => 12],
            ['id' => 2, 'nombre' => 'Robótica', 'plazas' => 8],
            ['id' => 3, 'nombre' => 'Dibujo', 'plazas' => 15],
        ];
        return view('talleres.index', ['talleres' => $talleres]);
    }

    public function talleres():array
    {
        return [
            ['id' => 1, 'nombre' => 'Fotografía', 'plazas' => 12],
            ['id' => 2, 'nombre' => 'Robótica', 'plazas' => 8],
            ['id' => 3, 'nombre' => 'Dibujo', 'plazas' => 15],
        ];
    }
    public function detalle(int $id)
    {
        $talleres = $this->talleres();
        foreach ($talleres as $taller) {
            if ($taller['id'] == $id) {
                // Nombre del archivo que tiene que abrir y la informacionque envia
                return view('talleres.detalle', ['taller' => $taller]);
            }
        }
        abort(404);
    }
}
