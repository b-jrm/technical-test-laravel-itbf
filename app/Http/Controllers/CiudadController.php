<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// use App\Models\Pais;
use App\Models\Ciudad;

class CiudadController extends Controller
{
    public function index(Request $request, $pais_id)
    {

        $ciudades = Ciudad::where('activo', true)->where("pais_id", $pais_id)->orderBy('nombre', 'ASC')->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de ciudades por pais',
            'data' => $ciudades
        ], 200);

    }

    public function filter($id)
    {

        $ciudad = Ciudad::where('activo', true)
                                    ->where("pais_id", $id)
                                    ->first();

        if (!$ciudad) {
            return response()->json([
                'success' => false,
                'message' => 'Ciudad no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Ciudad encontrada',
            'data' => $ciudad
        ], 200);

    }
}
