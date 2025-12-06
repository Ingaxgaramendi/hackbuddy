<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['error' => 'Credenciales incorrectas'], 401);
        }

        $user = Auth::user();

        // Creamos token Sanctum
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login exitoso',
            'token'   => $token,
            'user'    => $user
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();

        // If the current access token object has a delete method, use it.
        if ($token && method_exists($token, 'delete')) {
            $token->delete();
        } elseif ($request->user() && method_exists($request->user(), 'tokens')) {
            // Fallback: delete by token id if available, otherwise delete all tokens.
            $currentId = $token ? $token->id : null;
            if ($currentId) {
                $request->user()->tokens()->where('id', $currentId)->delete();
            } else {
                $request->user()->tokens()->delete();
            }
        }

        return response()->json(['message' => 'Logout exitoso']);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
