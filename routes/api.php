<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

use App\Http\Controllers\ConsultasController;

// Ruta para el Punto 1 (Prueba de scope)
Route::get('graduates', [ConsultasController::class, 'index']);

// Ruta para el Punto 2 (Egresados,Titulos,Empresas)
Route::get('consultas-egresados', [ConsultasController::class, 'obtenerEgresadosCompletos']);
