<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Tipo;

class TipoController extends Controller
{
    public function index()
    {

        $tipos = Tipo::select("tipo_id AS id", "nombre")->where('activo', true)->orderBy('nombre', 'ASC')->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de tipos',
            'data' => $tipos
        ], 200);

    }

    public function filter($id)
    {

        $tipo = Tipo::where('activo', true)
                    ->where("tipo_id", $id)
                    ->first();

        if (!$tipo) {
            return response()->json([
                'success' => false,
                'message' => 'Tipo no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tipo encontrado',
            'data' => $tipo
        ], 200);

    }
}
