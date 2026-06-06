<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

use App\Http\Controllers\ConsultasController;

//ruta scope
Route::get('graduates', [ConsultasController::class, 'index']);

//ruta 2 
Route::get('consultas-egresados', [ConsultasController::class, 'obtenerEgresadosCompletos']);
