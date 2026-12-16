<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\RegimenTributario;

class RegimenTributarioController extends Controller
{
    public function index()
    {

        $regimenesTributarios = RegimenTributario::where('activo', true)->orderBy('nombre', 'ASC')->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de regimenes tributarios',
            'data' => $regimenesTributarios
        ], 200);

    }

    public function filter($id)
    {

        $regimenTributario = RegimenTributario::where('activo', true)
                                    ->where("regimen_tributario_id", $id)
                                    ->first();

        if (!$regimenTributario) {
            return response()->json([
                'success' => false,
                'message' => 'Regimen tributario no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Regimen tributario encontrado',
            'data' => $regimenTributario
        ], 200);

    }
}
