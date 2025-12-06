<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestAutomatico;
use App\Models\Simulacion;
use Illuminate\Http\Request;

class AdminTestController extends Controller
{
public function index(Request $request)
{
    $query = TestAutomatico::query();

    if ($request->filled('buscar')) {
        $query->where('nombre', 'like', '%'.$request->buscar.'%');
    }

    if ($request->filled('simulacion_id')) {
        $query->where('simulacion_id', $request->simulacion_id);
    }

    if ($request->filled('tipo_test')) {
        $query->where('tipo_test', $request->tipo_test);
    }

    $tests = $query->with('simulacion')->paginate(10);

    $simulaciones = Simulacion::orderBy('titulo')->get();

    return view('admin.tests.index', compact('tests', 'simulaciones'));
}


    public function storeFromSimulacion(Request $request, Simulacion $simulacion)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo_test' => 'required|string',
            'script' => 'nullable|string',
            'resultado_esperado' => 'nullable|string',
            'puntos' => 'required|integer|min:1',
        ]);

        $data['simulacion_id'] = $simulacion->id;

        TestAutomatico::create($data);

        return redirect()
            ->route('admin.simulaciones.edit', $simulacion->id)
            ->with('success', 'Test añadido correctamente.');
    }

    public function editFromSimulacion(Simulacion $simulacion, TestAutomatico $test)
    {
        return view('admin.tests.edit', compact('simulacion', 'test'));
    }

    public function updateFromSimulacion(Request $request, Simulacion $simulacion, TestAutomatico $test)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo_test' => 'required|string',
            'script' => 'nullable|string',
            'resultado_esperado' => 'nullable|string',
            'puntos' => 'required|integer|min:1',
        ]);

        $test->update($data);

        return redirect()
            ->route('admin.simulaciones.edit', $simulacion->id)
            ->with('success', 'Test actualizado correctamente.');
    }
public function createFromSimulacion(Simulacion $simulacion)
{
    return view('admin.tests.create', compact('simulacion'));
}

    public function destroy(TestAutomatico $test)
    {
        $test->delete();
        return back()->with('success', 'Test eliminado correctamente.');
    }
}