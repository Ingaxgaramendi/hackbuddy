<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlertaSeguridad;
use Illuminate\Http\Request;

class AlertaController extends Controller
{
    public function store(Request $request)
    {
        $alerta = AlertaSeguridad::create($request->all());

        return response()->json([
            'message' => 'Alerta creada',
            'data' => $alerta
        ]);
    }

    public function resolver($id)
    {
        $alerta = AlertaSeguridad::find($id);

        if (!$alerta) {
            return response()->json(['error' => 'Alerta no encontrada'], 404);
        }

        $alerta->update(['resuelta' => 1]);

        return response()->json(['message' => 'Alerta resuelta']);
    }
}