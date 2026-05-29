<?php

namespace App\Http\Controllers;

use App\Models\Graduate;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    //Actividad 2 Punto 1 Consulta general usando el scopeIncluded
    // Permite traer egresados y filtrar relaciones

    public function index()
    {
        // Llamamos al scopeIncluded() que se configuro en el modelo Graduate
        $graduates = Graduate::included()->get();

        return response()->json($graduates);
    }

    // Actividad 2 - Punto 2 Consulta especifica

    public function obtenerEgresadosCompletos()
    {
        // Usamos eager loading con with() para traer las relaciones Many-to-Many
        $graduates = Graduate::with(['academicTitles', 'companies'])
            ->included()
            ->get();

        return response()->json($graduates, 200);
    }
}
