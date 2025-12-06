<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\AnalisisSimulacion;
use App\Models\PreguntaPostSimulacion;
use App\Models\Maquina;

class AnalyticsController extends Controller{
    public function index()
    {
        $user = Auth::user();

        return [
            'precision_promedio' => $this->precision($user->id),
            'tiempo_reaccion_promedio' => 3.2,
            'vulnerabilidades_detectadas' => 88,
            'ranking_global' => 127,
            'recomendaciones_personalizadas' => $this->recomendaciones($user->id),
        ];
    }


    private function precision($user_id)
    {
        $pregs = PreguntaPostSimulacion::whereHas('analisis', fn($q)=>$q->where('user_id',$user_id))->get();

        if ($pregs->count() === 0) return 0;

        $correctas = $pregs->where('estado','correcto')->count();

        return round(($correctas / $pregs->count()) * 100);
    }

    private function recomendaciones($user_id)
    {
        return [
            [
                "icon" => "⚡",
                "titulo" => "Mejora tu tiempo de reacción",
                "descripcion" => "Detecta señales sospechosas más rápido."
            ],
        ];
    }
}