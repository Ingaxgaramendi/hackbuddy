<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OpenAIService;

class IAController extends Controller
{
   public function generarTest(Request $request)
{
    ini_set('max_execution_time', 120);

    $tema = $request->tema;
    $dificultad = $request->dificultad;
    $cantidad = (int) $request->cantidad;

    $prompt = "
    Genera EXACTAMENTE $cantidad preguntas en formato JSON válido.
    Cada pregunta debe tener esta estructura:
    [
      {
        \"pregunta\": \"texto\",
        \"opciones\": [\"A\", \"B\", \"C\", \"D\"],
        \"correcta\": 1,
        \"explicacion\": \"texto\"
      }
    ]
    Solo responde JSON puro.
    Tema: $tema / Dificultad: $dificultad
    ";

    $ia = new OpenAIService();
    $raw = $ia->generarJSON($prompt);

    if (!$raw) {
        return "La IA no devolvió texto.";
    }

    $limpio = trim($raw);
    $limpio = preg_replace('/```json/i', '', $limpio);
    $limpio = preg_replace('/```/', '', $limpio);

    $preguntas = json_decode($limpio, true);

    if (!is_array($preguntas)) {
        return "JSON inválido: " . $limpio;
    }

    return view("user.tests.play", ["preguntas" => $preguntas]);
}


public function resolver(Request $request)
{
    $correctas = $request->correcta;      // Respuestas correctas enviadas como hidden
    $respuestas = $request->respuesta;    // Respuestas que marcó el usuario

    $total = count($correctas);
    $puntaje = 0;

    for ($i = 0; $i < $total; $i++) {
        if (isset($respuestas[$i]) && $respuestas[$i] == $correctas[$i]) {
            $puntaje++;
        }
    }

    return view("user.tests.resultado", compact("puntaje", "total"));
}

}