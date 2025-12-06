<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Maquina;
use Illuminate\Support\Facades\Auth;

class HistorialController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $historial = Maquina::with('simulacion')
            ->where('user_id', $user->id)
            ->orderBy('id', 'DESC')
            ->get();

        return view('historial.index', compact('historial'));
    }

    public function exportar(Maquina $maquina)
    {
        // Aquí generas PDF o JSON
        return response()->json([
            'simulacion' => $maquina->simulacion->titulo,
            'puntuacion' => $maquina->analisis->puntuacion_final ?? 0,
        ]);
    }
}
