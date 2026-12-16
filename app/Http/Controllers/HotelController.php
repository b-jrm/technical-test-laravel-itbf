<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Hotel;

class HotelController extends Controller
{

    public function index(Request $request)
    {

        $hoteles = Hotel::where('activo', true)->orderBy('razon_social', 'ASC')->get();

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
            'ciudad_id' => 'required|numeric',
            'responsabilidad_fiscal_id' => 'nullable|numeric',
            'ciiu_id' => 'nullable|numeric',
            'regimen_tributario_id' => 'nullable|numeric',
            'registro_nacional_turismo' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $validator->errors()
            ], 422);
        }

        $sucursal = Hotel::create([
            'razon_social' => $request->razon_social,
            'correo_electronico' => $request->correo_electronico,
            'telefono' => $request->telefono,
            'direccion_fiscal' => $request->direccion_fiscal,
            'ciudad_id' => $request->ciudad_id,
            'responsabilidad_fiscal_id' => $request->responsabilidad_fiscal_id,
            'ciiu_id' => $request->ciiu_id,
            'regimen_tributario_id' => $request->regimen_tributario_id,
            'registro_nacional_turismo' => $request->registro_nacional_turismo
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hotel creado correctamente',
            'data' => $sucursal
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
            'ciudad_id' => 'required|numeric',
            'responsabilidad_fiscal_id' => 'nullable|numeric',
            'ciiu_id' => 'nullable|numeric',
            'regimen_tributario_id' => 'nullable|numeric',
            'registro_nacional_turismo' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $validator->errors()
            ], 422);
        }

        $hotel->update([
            'razon_social' => $request->razon_social,
            'correo_electronico' => $request->correo_electronico,
            'telefono' => $request->telefono,
            'direccion_fiscal' => $request->direccion_fiscal,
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
