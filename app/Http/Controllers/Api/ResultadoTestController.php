<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ResultadoTest;
use Illuminate\Http\Request;

class ResultadoTestController extends Controller
{
    public function store(Request $request)
    {
        $resultado = ResultadoTest::create([
            'test_id'    => $request->test_id,
            'user_id'    => auth()->id(),
            'maquina_id' => $request->maquina_id,
            'resultado'  => $request->resultado,
            'detalles'   => $request->detalles
        ]);

        return response()->json([
            'message' => 'Resultado registrado',
            'data' => $resultado
        ]);
    }
}
