<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Simulacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSimulacionController extends Controller
{
    /**
     * LISTADO
     */
    public function index()
    {
        $simulaciones = Simulacion::latest()->paginate(12);
        return view('admin.simulaciones.index', compact('simulaciones'));
    }

    /**
     * FORM CREAR
     */
    public function create()
    {
        return view('admin.simulaciones.create');
    }

    /**
     * GUARDAR SIMULACIÓN
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'tipo' => 'required',
            'categoria' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'nivel' => 'required',
            'puntaje_maximo' => 'required|integer',
            'contenido_teorico' => 'nullable|string',
            'usa_vm' => 'required|boolean',
            'docker_image' => 'nullable|string|max:255',
            'imagen' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('simulaciones', 'public');
        }

        Simulacion::create($data);

        return redirect()->route('admin.simulaciones.index')
            ->with('success', 'Simulación creada correctamente');
    }

    /**
     * FORM EDITAR
     */
    public function edit(Simulacion $simulacion)
    {
        return view('admin.simulaciones.edit', compact('simulacion'));
    }

    /**
     * ACTUALIZAR SIMULACIÓN
     */
    public function update(Request $request, Simulacion $simulacion)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'tipo' => 'required',
            'categoria' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'nivel' => 'required',
            'puntaje_maximo' => 'required|integer',
            'contenido_teorico' => 'nullable|string',
            'usa_vm' => 'required|boolean',
            'docker_image' => 'nullable|string|max:255',
            'imagen' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('imagen')) {

            if ($simulacion->imagen && Storage::disk('public')->exists($simulacion->imagen)) {
                Storage::disk('public')->delete($simulacion->imagen);
            }

            $data['imagen'] = $request->file('imagen')->store('simulaciones', 'public');
        }

        $simulacion->update($data);

        return redirect()->route('admin.simulaciones.index')
            ->with('success', 'Simulación actualizada correctamente');
    }

    /**
     * ELIMINAR SIMULACIÓN
     */
    public function destroy(Simulacion $simulacion)
    {
        if ($simulacion->imagen && Storage::disk('public')->exists($simulacion->imagen)) {
            Storage::disk('public')->delete($simulacion->imagen);
        }

        $simulacion->delete();

        return redirect()->route('admin.simulaciones.index')
            ->with('success', 'Simulación eliminada correctamente');
    }


    /**
 * MOSTRAR SIMULACIÓN
 */
public function show(Simulacion $simulacion)
{
    return view('admin.simulaciones.show', compact('simulacion'));
}

}