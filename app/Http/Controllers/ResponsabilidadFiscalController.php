<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ResponsabilidadFiscal;

class ResponsabilidadFiscalController extends Controller
{
    public function index()
    {

        $responsabilidadesFiscales = ResponsabilidadFiscal::where('activo', true)->orderBy('nombre', 'ASC')->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de responsabilidades fiscales',
            'data' => $responsabilidadesFiscales
        ], 200);

    }

    public function filter($id)
    {

        $responsabilidadFiscal = ResponsabilidadFiscal::where('activo', true)
                                    ->where("responsabilidad_fiscal_id", $id)
                                    ->first();

        if (!$responsabilidadFiscal) {
            return response()->json([
                'success' => false,
                'message' => 'Responsabilidad fiscal no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Responsabilidad fiscal encontrada',
            'data' => $responsabilidadFiscal
        ], 200);

    }
}
