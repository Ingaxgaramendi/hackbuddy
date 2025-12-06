<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogWeb;
use Illuminate\Http\Request;

class AdminLogController extends Controller
{
    // LISTADO
    public function index(Request $request)
    {
        $query = LogWeb::with('machine.simulacion');

        // Filtros avanzados
        if ($request->metodo) {
            $query->where('metodo', $request->metodo);
        }

        if ($request->status_code) {
            $query->where('status_code', $request->status_code);
        }

        if ($request->search) {
            $query->where('endpoint', 'like', "%{$request->search}%");
        }

        $logs = $query->orderBy('id', 'desc')->paginate(20);

        return view('admin.logs.index', compact('logs'));
    }

    // DETALLE
    public function show(LogWeb $log)
    {
        return view('admin.logs.show', compact('log'));
    }
}