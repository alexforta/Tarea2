<?php

namespace App\Datos;
use Illuminate\Http\Request;

class Catalogo
{
    public function index()
    {
        $talleres = [
            ['id' => 1, 'nombre' => 'Fotografía', 'plazas' => 12],
            ['id' => 2, 'nombre' => 'Robótica', 'plazas' => 8],
            ['id' => 3, 'nombre' => 'Dibujo', 'plazas' => 15],
        ];
        return view('catalogo.index', ['talleres' => $talleres]);
    }


    public static function todos(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Fotografía', 'precio' => 12],
            ['id' => 2, 'nombre' => 'Robótica', 'precio' => 18],
            ['id' => 3, 'nombre' => 'Dibujo', 'precio' => 10],
        ];
    }

    
    public function detalle(int $id)
    {
        $talleres = $this->todos();
        foreach ($talleres as $taller) {
            if ($taller['id'] == $id) {
                // Nombre del archivo que tiene que abrir y la informacionque envia
                return view('talleres.detalle', ['taller' => $taller]);
            }
        }
        abort(404);
    }

    public function formulario()
    {
        return view('inscripcion.formulario');
    }
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'plazas' => 'required|integer|min:1|max:4',
        ]);
        return view('inscripcion.confirmacion', [
            'nombre' => $datos['nombre'],
            'plazas' => (int) $datos['plazas'],
        ]);
    }
}
