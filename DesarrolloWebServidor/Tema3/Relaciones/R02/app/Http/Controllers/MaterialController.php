<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class MaterialController extends Controller
{
    public function formulario()
    {
        return view('material.formulario');
    }
    
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'material' => 'required|in:Portátil,Proyector,Tablet',
            'unidades' => 'required|integer|min:1|max:3',
        ]);
        return view('material.confirmacion', ['datos' => $datos]);
    }
}