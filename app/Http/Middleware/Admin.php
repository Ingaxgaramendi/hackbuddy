<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();


        if (!$user) {
            return redirect('/login');
        }

        // 1. Debe tener is_admin = 1
        if ($user->is_admin != 1) {
            abort(403, 'Acceso denegado: no eres administrador.');
        }

        // 2. Debe ser correo corporativo hackbuddy.com
        if (!str_ends_with($user->email, '@hackbuddy.com')) {
            abort(403, 'Acceso denegado: correo no autorizado.');
        }

        return $next($request);
    }
}