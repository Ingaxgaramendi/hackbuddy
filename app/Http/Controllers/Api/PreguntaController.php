<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PreguntaPostSimulacion;

class PreguntaController extends Controller
{
    public function index($simulacion_id)
    {
        return response()->json(
            PreguntaPostSimulacion::where('simulacion_id', $simulacion_id)->get()
        );
    }
}