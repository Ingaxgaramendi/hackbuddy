<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FlagUsuario;
use Illuminate\Http\Request;

class FlagController extends Controller
{
    public function capturar(Request $request)
    {
        $captura = FlagUsuario::create([
            'flag_id'    => $request->flag_id,
            'maquina_id' => $request->maquina_id,
            'user_id'    => auth()->id(),
            'capturado_en' => now(),
        ]);

        return response()->json([
            'message' => 'Flag capturada correctamente',
            'data' => $captura
        ]);
    }
}