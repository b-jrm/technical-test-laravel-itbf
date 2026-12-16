<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Acomodacion;

class AcomodacionController extends Controller
{
    public function index()
    {

        $acomodaciones = Acomodacion::where('activo', true)->orderBy('nombre', 'ASC')->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de acomodaciones',
            'data' => $acomodaciones
        ], 200);

    }

    public function filter($id)
    {

        $acomodacion = Acomodacion::where('activo', true)
                    ->where("acomodacion_id", $id)
                    ->first();

        if (!$acomodacion) {
            return response()->json([
                'success' => false,
                'message' => 'Acomodacion no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Acomodacion encontrado',
            'data' => $acomodacion
        ], 200);

    }
}
