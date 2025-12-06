<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Simulacion;
use App\Models\Flag;
use Illuminate\Http\Request;

class AdminFlagController extends Controller
{
    public function createFromSimulacion(Simulacion $simulacion)
    {
        return view('admin.flags.create', compact('simulacion'));
    }

    public function storeFromSimulacion(Request $request, Simulacion $simulacion)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'puntos' => 'required|integer|min:1',
        ]);

        $data['simulacion_id'] = $simulacion->id;

        Flag::create($data);

        return redirect()
            ->route('admin.simulaciones.edit', $simulacion->id)
            ->with('success', 'Flag añadida correctamente.');
    }

    // 👉 EDITAR FLAG DESDE UNA SIMULACIÓN
    public function editFromSimulacion(Simulacion $simulacion, Flag $flag)
    {
        return view('admin.flags.edit', compact('simulacion', 'flag'));
    }

    // 👉 ACTUALIZAR FLAG DESDE SIMULACIÓN
    public function updateFromSimulacion(Request $request, Simulacion $simulacion, Flag $flag)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'puntos' => 'required|integer|min:1',
        ]);

        $flag->update($data);

        return redirect()
            ->route('admin.simulaciones.edit', $simulacion->id)
            ->with('success', 'Flag actualizada correctamente.');
    }

    // 👉 ELIMINAR FLAG NORMAL
    public function destroy(Flag $flag)
    {
        $simId = $flag->simulacion_id;
        $flag->delete();

        return redirect()
            ->route('admin.simulaciones.edit', $simId)
            ->with('success', 'Flag eliminada correctamente.');
    }
}