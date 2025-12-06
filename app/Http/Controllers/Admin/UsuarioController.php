<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Mostrar lista de usuarios.
     */
  public function index(Request $request)
{
    $query = User::query();

    // BUSCADOR
    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
        });
    }

    // FILTRO DE ROL
    if ($request->filled('rol') && $request->rol !== 'todos') {
        $query->where('is_admin', $request->rol == 'admin' ? 1 : 0);
    }

    // ORDENADO
    if ($request->filled('orden')) {
        switch ($request->orden) {
            case 'recientes':
                $query->orderBy('id', 'desc');
                break;
            case 'antiguos':
                $query->orderBy('id', 'asc');
                break;
            case 'nombre_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'nombre_desc':
                $query->orderBy('name', 'desc');
                break;
        }
    } else {
        // Default
        $query->orderBy('id', 'desc');
    }

    $usuarios = $query->paginate(10)->withQueryString();

    return view('admin.usuarios.index', compact('usuarios'));
}


    /**
     * Formulario para crear admin.
     */
 public function create()
    {
        return view('admin.usuarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'is_admin' => 'nullable|boolean',
        ]);

        // Validación del dominio hackbuddy.com SI marca admin
        if ($request->is_admin && !str_ends_with($request->email, '@hackbuddy.com')) {
            return back()
                ->withErrors(['is_admin' => 'Solo correos @hackbuddy.com pueden ser administradores'])
                ->withInput();
        }

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->is_admin ? 1 : 0,
        ]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario creado correctamente');
    }

    public function edit(User $usuario)
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'password' => 'nullable|min:6|confirmed',
            'is_admin' => 'nullable|boolean',
        ]);

        // Validación dominio hackbuddy para admins
        if ($request->is_admin && !str_ends_with($request->email, '@hackbuddy.com')) {
            return back()
                ->withErrors(['is_admin' => 'Solo correos @hackbuddy.com pueden ser administradores'])
                ->withInput();
        }

        $usuario->name = $request->name;
        $usuario->email = $request->email;

        if ($request->password) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->is_admin = $request->is_admin ? 1 : 0;
        $usuario->save();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado correctamente');
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario eliminado correctamente');
    }
}
