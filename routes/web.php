<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');

    $rutas = Route::getRoutes()->getRoutes();

    $rutasApi = array_filter($rutas, function ($ruta) {
        return str_starts_with($ruta->uri(), 'api/');
    });

    return response()->json([
        'success' => true,
        'message' => 'Listado endpoints',
        'data' => $rutasApi
    ], 200);
});
