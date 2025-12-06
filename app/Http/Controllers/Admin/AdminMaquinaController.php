<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Maquina;
use Illuminate\Http\Request;

class AdminMaquinaController extends Controller
{
    // LISTADO
public function index(Request $request)
{
    $query = Maquina::query()->with(['simulacion', 'user']);

    // BÚSQUEDA GENERAL
    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('codigo', 'like', "%{$request->search}%")
              ->orWhere('nombre_container', 'like', "%{$request->search}%")
              ->orWhere('url_acceso', 'like', "%{$request->search}%");
        });
    }

    // FILTRO POR SIMULACIÓN
    if ($request->filled('simulacion_id')) {
        $query->where('simulacion_id', $request->simulacion_id);
    }

    // FILTRO POR USUARIO
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    // FILTRO POR ESTADO
    if ($request->filled('estado')) {
        $query->where('estado', $request->estado);
    }

    $maquinas = $query->latest()->paginate(12);

    $simulaciones = \App\Models\Simulacion::orderBy('titulo')->get();
    $usuarios = \App\Models\User::orderBy('name')->get();

    return view('admin.maquinas.index', compact('maquinas', 'simulaciones', 'usuarios'));
}


    // DETALLE
    public function show(Maquina $maquina)
    {
        $maquina->load(['simulacion', 'user', 'logs', 'ataques', 'flagsUsuario']);

        return view('admin.maquinas.show', compact('maquina'));
    }

    // ELIMINAR
    public function destroy(Maquina $maquina)
    {
        $maquina->delete();

        return redirect()
            ->route('admin.maquinas.index')
            ->with('success', 'Máquina eliminada correctamente.');
    }
}
