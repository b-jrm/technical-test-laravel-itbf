<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\PaisController;
use App\Http\Controllers\CiudadController;
use App\Http\Controllers\ResponsabilidadFiscalController;
use App\Http\Controllers\ActividadEconomicaController;
use App\Http\Controllers\RegimenTributarioController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\AcomodacionController;
use App\Http\Controllers\HabitacionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')
    ->prefix('auth')
    ->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);

});

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/paises', [PaisController::class, 'index']);

    Route::get('/ciudades/{pais_id}', [CiudadController::class, 'index']);

    Route::get('/responsabilidades_fiscales', [ResponsabilidadFiscalController::class, 'index']);
    Route::get('/responsabilidad_fiscal/{id}', [ResponsabilidadFiscalController::class, 'filter']);

    Route::get('/actividades_economicas', [ActividadEconomicaController::class, 'index']);
    Route::get('/actividad_economica/{id}', [ActividadEconomicaController::class, 'filter']);

    Route::get('/regimenes_tributarios', [RegimenTributarioController::class, 'index']);
    Route::get('/regimen_tributario/{id}', [RegimenTributarioController::class, 'filter']);

    Route::get('/tipos', [TipoController::class, 'index']);
    Route::get('/tipo/{id}', [TipoController::class, 'filter']);

    Route::get('/acomodaciones', [AcomodacionController::class, 'index']);
    Route::get('/acomodacion/{id}', [AcomodacionController::class, 'filter']);
    Route::get('/acomodaciones_por_tipo/{id}', [AcomodacionController::class, 'filterByType']);

    Route::get('/habitaciones/{hotel_id?}', [HabitacionController::class, 'index']);
    Route::get('/habitacion/{id}', [HabitacionController::class, 'filter']);
    Route::post('/habitacion/{id}', [HabitacionController::class, 'store']);
    Route::post('/habitacion/procesar/{id}', [HabitacionController::class, 'update']);

    Route::get('/hoteles', [HotelController::class, 'index']);
    Route::post('/hotel', [HotelController::class, 'store']);
    Route::get('/hoteles/{id}', [HotelController::class, 'filter']);
    Route::put('/hoteles/{id}', [HotelController::class, 'update']);
    Route::delete('/hoteles/{id}', [HotelController::class, 'destroy']);

});



