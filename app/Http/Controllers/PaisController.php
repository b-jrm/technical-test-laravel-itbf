<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pais;

class PaisController extends Controller
{
    public function index(Request $request)
    {

        $paises = Pais::where('activo', true)->orderBy('nombre', 'ASC')->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de paises',
            'data' => $paises
        ], 200);

    }
}
