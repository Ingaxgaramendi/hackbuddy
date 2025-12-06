<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AnalisisSimulacion;

class AnalisisWebController extends Controller
{
    public function show($id)
    {
        $analisis = AnalisisSimulacion::with('maquina.simulacion')->findOrFail($id);

        return view('analisis.show', compact('analisis'));
    }
}