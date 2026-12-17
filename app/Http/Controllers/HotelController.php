<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\Hotel;

class HotelController extends Controller
{

    public function index(Request $request)
    {

        $hoteles = Hotel::with(['ciudad.pais'])
                    ->where('activo', true)
                    ->orderBy('razon_social', 'ASC')
                    ->get();

        if( $hoteles ){
            foreach($hoteles as $key => $hotel){
                $hotel->pais_id = $hotel->ciudad->pais_id;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Listado de hoteles.',
            'data' => $hoteles
        ], 200);

    }

    public function filter(Request $request, $id)
    {
        $hotel = Hotel::find($id);

        if (!$hotel) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Hotel encontrado',
            'data' => $hotel
        ], 200);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'razon_social' => 'required|string|max:150',
            'correo_electronico' => 'required|string|max:150',
            'telefono' => 'required|string|max:15',
            'direccion_fiscal' => 'required|string|max:150',
            'capacidad_maxima' => 'required|integer|min:1|max:999',
            'ciudad_id' => 'required|numeric',
            'responsabilidad_fiscal_id' => 'nullable|numeric',
            'ciiu_id' => 'nullable|numeric',
            'regimen_tributario_id' => 'nullable|numeric',
            'registro_nacional_turismo' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $hotel = Hotel::create([
            'razon_social' => $request->razon_social,
            'correo_electronico' => $request->correo_electronico,
            'telefono' => $request->telefono,
            'direccion_fiscal' => $request->direccion_fiscal,
            'capacidad_maxima' => $request->capacidad_maxima,
            'ciudad_id' => $request->ciudad_id,
            'responsabilidad_fiscal_id' => $request->responsabilidad_fiscal_id > 0 ? $request->responsabilidad_fiscal_id : null,
            'ciiu_id' => $request->ciiu_id > 0 ? $request->ciiu_id : null,
            'regimen_tributario_id' => $request->regimen_tributario_id > 0 ? $request->regimen_tributario_id : null,
            'registro_nacional_turismo' => $request->registro_nacional_turismo ?? ''
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hotel creado correctamente',
            'data' => $hotel
        ], 201);
        
    }

    public function update(Request $request, $id)
    {
        $hotel = Hotel::find($id);

        if (!$hotel) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel no encontrado.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'razon_social' => 'required|string|max:150',
            'correo_electronico' => 'required|string|max:150',
            'telefono' => 'required|string|max:15',
            'direccion_fiscal' => 'required|string|max:150',
            'capacidad_maxima' => 'required|integer|min:1|max:999',
            'ciudad_id' => 'required|numeric',
            'responsabilidad_fiscal_id' => 'nullable|numeric',
            'ciiu_id' => 'nullable|numeric',
            'regimen_tributario_id' => 'nullable|numeric',
            'registro_nacional_turismo' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $hotel->update([
            'razon_social' => $request->razon_social,
            'correo_electronico' => $request->correo_electronico,
            'telefono' => $request->telefono,
            'direccion_fiscal' => $request->direccion_fiscal,
            'capacidad_maxima' => $request->capacidad_maxima,
            'ciudad_id' => $request->ciudad_id,
            'responsabilidad_fiscal_id' => $request->responsabilidad_fiscal_id,
            'ciiu_id' => $request->ciiu_id,
            'regimen_tributario_id' => $request->regimen_tributario_id,
            'registro_nacional_turismo' => $request->registro_nacional_turismo
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hotel actualizado correctamente',
            'data' => $hotel->fresh()
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $hotel = Hotel::find($id);

        if (!$hotel) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel no encontrado'
            ], 404);
        }

        $hotel->update([
            'activo' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hotel eliminado correctamente'
        ], 200);
    }
    
}
