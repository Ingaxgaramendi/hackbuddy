<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Simulacion;
use App\Models\Maquina;

class SimulacionWebController extends Controller
{
public function index()
{
    $simulaciones = Simulacion::all();
    return view('user.simulaciones.index', compact('simulaciones'));
}

public function show($slug)
{
    $sim = Simulacion::where('slug', $slug)->firstOrFail();

    $maquina = Maquina::where('user_id', Auth::id())
                      ->where('simulacion_id', $sim->id)
                      ->where('estado', 'activa')
                      ->first();

    return view('user.simulaciones.show', [
        'simulacion' => $sim,
        'maquina'    => $maquina
    ]);
}


    public function iniciar($slug)
{
    $sim = Simulacion::where('slug', $slug)->firstOrFail();

    // Crear request manual
    $req = new \Illuminate\Http\Request([
        'simulacion_id' => $sim->id
    ]);

    // Llamar directamente al API controller (sin HTTP)
    $api = new \App\Http\Controllers\Api\MaquinaController();
    $response = $api->crear($req);

    if ($response->status() !== 200) {
        return back()->with('error', 'No se pudo iniciar la simulación');
    }

    $url = $response->getData()->url;

    return redirect()->away($url);
}



    public function continuar(Maquina $maquina)
    {
        if ($maquina->user_id !== Auth::id()) {
            abort(403);
        }

        return redirect()->away("http://localhost:{$maquina->puerto}");
    }
}