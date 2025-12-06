<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Simulacion;

class SimulacionController extends Controller
{
    public function index()
    {
        return Simulacion::all();
    }

    public function show($id)
    {
        return Simulacion::findOrFail($id);
    }
}
