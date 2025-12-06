<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccionUsuario;
use Illuminate\Http\Request;

class AccionUsuarioController extends Controller
{
    public function registrar(Request $request)
    {
        $accion = AccionUsuario::create([
            'user_id'    => auth()->id(),
            'maquina_id' => $request->maquina_id,
            'accion'     => $request->accion,
            'descripcion'=> $request->descripcion,
            'resultado'  => $request->resultado
        ]);

        return response()->json([
            'message' => 'Acción registrada',
            'data' => $accion
        ]);
    }
}
