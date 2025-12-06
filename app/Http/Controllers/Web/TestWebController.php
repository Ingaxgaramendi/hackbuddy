<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PreguntaPostSimulacion;
use App\Models\AnalisisSimulacion;
use Illuminate\Http\Request;

class TestWebController extends Controller
{


    /**
     * Mostrar tests recientes del usuario
     */
    public function index()
    {
        $userId = auth()->id();

        $recientes = PreguntaPostSimulacion::whereHas('analisis', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->orderBy('id', 'DESC')
            ->limit(10)
            ->get();

        return view('user.tests.index', compact('recientes'));
    }

    /**
     * Mostrar el test de un análisis específico
     */
    public function show($analisis_id)
    {
        $analisis = AnalisisSimulacion::findOrFail($analisis_id);

        // Seguridad: el test debe pertenecer al usuario
        if ($analisis->user_id !== auth()->id()) {
            abort(403, "No puedes acceder a este test.");
        }

        $preguntas = PreguntaPostSimulacion::where('analisis_id', $analisis_id)->get();

        return view('user.tests.show', compact('preguntas', 'analisis'));
    }

    /**
     * Guardar las respuestas del test
     */
    public function responder(Request $request, $analisis_id)
    {
        $analisis = AnalisisSimulacion::findOrFail($analisis_id);

        // Seguridad
        if ($analisis->user_id !== auth()->id()) {
            abort(403, "No puedes responder este test.");
        }

        foreach ($request->respuestas as $pid => $respuesta) {

            $p = PreguntaPostSimulacion::find($pid);

            if (!$p) continue;

            $p->respuesta_usuario = $respuesta;
            $p->estado = $respuesta === $p->respuesta_correcta ? 'correcto' : 'incorrecto';
            $p->save();
        }

        return redirect()->route('tests.resultado', $analisis_id);
    }

    /**
     * Mostrar resultado final del test
     */
    public function resultado($analisis_id)
    {
        $analisis = AnalisisSimulacion::findOrFail($analisis_id);

        if ($analisis->user_id !== auth()->id()) {
            abort(403);
        }

        $preguntas = PreguntaPostSimulacion::where('analisis_id', $analisis_id)->get();

        return view('user.tests.resultado', compact('preguntas', 'analisis'));
    }
}
