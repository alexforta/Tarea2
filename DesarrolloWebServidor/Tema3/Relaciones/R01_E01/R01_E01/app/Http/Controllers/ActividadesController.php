<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActividadesController extends Controller
{
    public function actividades(): array
    {
        return [
            ['id' => 1, 'titulo' => 'Taller de fotografía', 'hora' => '10:00'],
            ['id' => 2, 'titulo' => 'Taller de robótica', 'hora' => '12:00'],
            ['id' => 3, 'titulo' => 'Taller de dibujo', 'hora' => '16:30'],
        ];
    }
    public function index()
    {
        $actividades = $this->actividades();
        return view('actividades.actividades', ['actividades' => $actividades]);
    }
}
