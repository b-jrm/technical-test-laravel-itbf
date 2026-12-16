<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Habitacion;

class HabitacionController extends Controller
{
    public function index($hotel_id)
    {

        $habitaciones = Habitacion::where('activo', true)
                            ->when($hotel_id !== null, function ($query) use ($hotel_id) {
                                $query->where('hotel_id', $hotel_id);
                            })
                            ->orderBy('numero', 'ASC')
                            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de habitaciones por hotel',
            'data' => $tipos
        ], 200);

    }

    public function filter($id)
    {

        $tipo = Habitacion::where('activo', true)
                    ->where("habitacion_id", $id)
                    ->first();

        if (!$tipo) {
            return response()->json([
                'success' => false,
                'message' => 'Habitación no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Habitación encontrada',
            'data' => $tipo
        ], 200);

    }
}
