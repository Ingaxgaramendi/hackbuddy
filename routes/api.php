<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Api\MaquinaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SimulacionController;

/*
|--------------------------------------------------------------------------
| RUTAS ABIERTAS
|--------------------------------------------------------------------------
*/
Route::get('/ping', fn() => response()->json(['status' => 'ok']));

// Login API (solo móvil o externo)
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS CON SANCTUM
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Perfil del usuario autenticado
    Route::get('/user', [AuthController::class, 'user']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | SIMULACIONES (solo lectura)
    |--------------------------------------------------------------------------
    */
    Route::get('/simulaciones', [SimulacionController::class, 'index']);
    Route::get('/simulaciones/{id}', [SimulacionController::class, 'show']);

    /*
    |--------------------------------------------------------------------------
    | MÁQUINAS (Mini-VMs)
    |--------------------------------------------------------------------------
    */

    // ESTA ES LA RUTA QUE FALTABA REY 🔥🔥🔥
    Route::post('/maquinas/crear', [MaquinaController::class, 'crear'])
        ->name('api.maquinas.crear');

    Route::get('/maquinas/{id}', [MaquinaController::class, 'estado'])
        ->name('api.maquinas.estado');

    Route::post('/maquinas/{id}/stop', [MaquinaController::class, 'stop'])
        ->name('api.maquinas.stop');

    Route::delete('/maquinas/{id}', [MaquinaController::class, 'destroy'])
        ->name('api.maquinas.destroy');
});