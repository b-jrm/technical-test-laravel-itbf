<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Acomodacion;
use App\Models\TipoAcomodacion;

class AcomodacionController extends Controller
{
    public function index()
    {

        $acomodaciones = Acomodacion::select("acomodacion_id AS id", "nombre")->where('activo', true)->orderBy('nombre', 'ASC')->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de acomodaciones',
            'data' => $acomodaciones
        ], 200);

    }

    public function filter($id)
    {

        $acomodacion = Acomodacion::select("acomodacion_id AS id", "nombre")->where('activo', true)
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

    public function filterByType($id)
    {

        $acomodaciones = $data = TipoAcomodacion::with([
                            'tipo',
                            'acomodacion'
                        ])->where("tipo_id", $id)
                            ->get();

        if (!$acomodaciones) {
            return response()->json([
                'success' => false,
                'message' => 'Acomodaciones no encontrado'
            ], 404);
        }

        $objAcomodaciones = [];
        foreach($acomodaciones as $aco){
            array_push($objAcomodaciones, [
                'id' => $aco->acomodacion->acomodacion_id,
                'nombre' => $aco->acomodacion->nombre
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Acomodaciones encontrado',
            'data' => $objAcomodaciones
        ], 200);

    }

}
