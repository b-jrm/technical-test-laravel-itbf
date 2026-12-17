<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\Habitacion;
use App\Models\TipoAcomodacion;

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
            'data' => $habitaciones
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

    public function store(Request $request, $hotel_id){

        $validator = Validator::make($request->all(), [
            'cantidad' => 'required|numeric',
            'tipo_id' => 'required|numeric',
            'acomodacion_id' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $relacion_tipos_acomodacion = TipoAcomodacion::where("tipo_id",$request->tipo_id)
                                        ->where("acomodacion_id",$request->acomodacion_id)
                                        ->first();

        if( !$relacion_tipos_acomodacion ){
            return response()->json([
                'success' => false,
                'message' => 'Tipo de acomodación no encontrada',
                'errors' => $validator->errors()
            ], 422);
        }

        $habitacion = Habitacion::create([
            'hotel_id' => $hotel_id,
            'cantidad' => $request->cantidad,
            'tipo_acomodacion_id' => $relacion_tipos_acomodacion->tipo_acomodacion_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Habitación creada correctamente',
            'data' => $habitacion
        ], 201);
        
    }

    public function update(Request $request, $id)
    {
        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return response()->json([
                'success' => false,
                'message' => 'Habitacion no encontrada'
            ], 404);
        }

         $validator = Validator::make($request->all(), [
            'cantidad' => 'required|numeric',
            'tipo_id' => 'required|numeric',
            'acomodacion_id' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $relacion_tipos_acomodacion = TipoAcomodacion::where("tipo_id",$request->tipo_id)
                                        ->where("acomodacion_id",$request->acomodacion_id)
                                        ->first();

        if( !$relacion_tipos_acomodacion ){
            return response()->json([
                'success' => false,
                'message' => 'Tipo de acomodación no encontrada',
                'errors' => $validator->errors()
            ], 422);
        }

        $habitacion->update([
            'cantidad' => $request->cantidad,
            'tipo_acomodacion_id' => $relacion_tipos_acomodacion->tipo_acomodacion_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Habitacion actualizada correctamente',
            'data' => $habitacion->fresh()
        ], 200);
    }
    
}
