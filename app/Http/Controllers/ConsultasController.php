<?php

namespace App\Http\Controllers;

use App\Models\Graduate;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    
    public function index()
    {
        
        $graduates = Graduate::included()->get();

        return response()->json($graduates);
    }

    
    public function obtenerEgresadosCompletos()
    {
       
        $graduates = Graduate::with(['academicTitles', 'companies'])
            ->included()
            ->get();

        return response()->json($graduates, 200);
    }
}
