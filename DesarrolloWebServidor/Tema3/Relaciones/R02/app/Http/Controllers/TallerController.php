<?php

namespace App\Http\Controllers;
use App\Datos\Catalogo;
use Illuminate\Http\Request;

class TallerController extends Controller
{
    public function index()
    {
        $talleres = [
            ['id' => 1, 'nombre' => 'Fotografía', 'precio' => 15],
            ['id' => 2, 'nombre' => 'Robótica', 'precio' => 25],
            ['id' => 3, 'nombre' => 'Dibujo', 'precio' => 10],
        ];
        return view('talleres.index', ['talleres' => $talleres]);
    }
    public function talleres():array
    {
        return [
            ['id' => 1, 'nombre' => 'Fotografía', 'precio' => 15],
            ['id' => 2, 'nombre' => 'Robótica', 'precio' => 25],
            ['id' => 3, 'nombre' => 'Dibujo', 'precio' => 10],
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

    public function formulario(int $id)
    {
        $taller = Catalogo::buscar($id);
        if ($taller === null) abort(404);
        return view('talleres.formulario', ['taller' => $taller]);
    }

    public function guardar(Request $request, int $id)
    {

        // $nombre = $request->nombre;
        $taller = Catalogo::buscar($id);
        if ($taller === null) abort(404);
        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'plazas' => 'required|integer|min:1|max:4',
        ]);
        $plazas = (int) $datos['plazas'];
        $total = $taller['precio'] * $plazas;
        return view('talleres.confirmacion', [
            'taller' => $taller, 'nombre' => $datos['nombre'],
            'plazas' => $plazas, 'total' => $total,
        ]);
    }
}
