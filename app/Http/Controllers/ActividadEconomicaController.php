<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ActividadEconomica;

class ActividadEconomicaController extends Controller
{
    public function index()
    {

        $actividadesEconomicas = ActividadEconomica::where('activo', true)->orderBy('nombre', 'ASC')->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de actividades economicas',
            'data' => $actividadesEconomicas
        ], 200);

    }

    public function filter($id)
    {

        $actividadEconomica = ActividadEconomica::where('activo', true)
                                    ->where("ciiu_id", $id)
                                    ->first();

        if (!$actividadEconomica) {
            return response()->json([
                'success' => false,
                'message' => 'Actividad economica no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Actividad economica encontrada',
            'data' => $actividadEconomica
        ], 200);

    }
}
