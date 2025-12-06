<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Simulacion;
use App\Models\AnalisisSimulacion;
use App\Models\PreguntaPostSimulacion;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Datos rápidos del usuario (nivel, puntos, ranking, etc.)
        $analisis = AnalisisSimulacion::where('user_id', $user->id)->get();
        $tests = PreguntaPostSimulacion::where('respuesta_usuario', '!=', null)
                                       ->whereHas('analisis', fn($q) => $q->where('user_id', $user->id))
                                       ->count();

        return view('dashboard.home', compact('user', 'analisis', 'tests'));
    }
}