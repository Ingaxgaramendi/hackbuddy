<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Maquina;
use App\Models\Simulacion;
use Illuminate\Support\Facades\Auth;

class MaquinaController extends Controller
{
    public function index()
    {
        return Maquina::where('user_id', Auth::id())->get();
    }

    public function crear(Request $request)
    {
        $request->validate([
            'simulacion_id' => 'required|exists:simulaciones,id'
        ]);

        $sim = Simulacion::findOrFail($request->simulacion_id);

        // PUERTO LIBRE REAL
        $puerto = $this->obtenerPuertoSeguro();
        if (!$puerto) {
            return response()->json([
                'error' => 'No hay puertos disponibles'
            ], 500);
        }

        // NOMBRE ÚNICO
        $nombre = "hb_" . $sim->slug . "_" . Auth::id() . "_" . time();

        // COMANDO DOCKER REAL (probado)
        $cmd = "docker run -d -p {$puerto}:80 --name {$nombre} {$sim->docker_image}";

        // EJECUTAR DOCKER Y CAPTURAR EL ID O ERROR
        $output = shell_exec($cmd . " 2>&1");

        // SI DOCKER NO CREÓ NADA → ERROR
        if (!$output || strlen(trim($output)) < 10) {
            return response()->json([
                'error' => 'Docker no pudo crear la máquina',
                'detalle' => $output
            ], 500);
        }

        // CONFIRMAR QUE EL CONTENEDOR EXISTE
        $check = shell_exec("docker ps -a --filter \"name={$nombre}\" --format \"{{.Names}}\"");

        if (!str_contains($check, $nombre)) {
            return response()->json([
                'error' => 'Docker no creó el contenedor (nombre no encontrado)',
                'detalle' => $output
            ], 500);
        }

        // GUARDAR EN BD
        $maquina = Maquina::create([
            'user_id' => Auth::id(),
            'simulacion_id' => $sim->id,
            'nombre_contenedor' => $nombre,
            'puerto' => $puerto,
            'estado' => 'activa'
        ]);

        return response()->json([
            'mensaje' => 'Máquina iniciada correctamente',
            'url' => "http://localhost:{$puerto}",
            'maquina' => $maquina
        ]);
    }

    public function estado($id)
    {
        return Maquina::where('user_id', Auth::id())->findOrFail($id);
    }

    public function stop($id)
    {
        $maq = Maquina::where('user_id', Auth::id())->findOrFail($id);

        shell_exec("docker stop {$maq->nombre_contenedor}");
        $maq->estado = 'detenida';
        $maq->save();

        return ['mensaje' => 'Máquina detenida'];
    }

    public function destroy($id)
    {
        $maq = Maquina::where('user_id', Auth::id())->findOrFail($id);

        shell_exec("docker stop {$maq->nombre_contenedor}");
        shell_exec("docker rm {$maq->nombre_contenedor}");

        $maq->estado = 'eliminada';
        $maq->save();

        return ['mensaje' => 'Máquina eliminada'];
    }

    private function obtenerPuertoSeguro($inicio = 3000, $fin = 3999)
    {
        for ($p = $inicio; $p <= $fin; $p++) {

            // Verificar si el puerto responde
            $con = @fsockopen("127.0.0.1", $p);
            if ($con) {
                fclose($con);
                continue;
            }

            // Verificar si está ocupado en Windows
            $check = shell_exec("netstat -ano | findstr :{$p}");
            if ($check) continue;

            return $p;
        }
        return null;
    }
}