<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// WEB - Usuario
use App\Http\Controllers\Web\SimulacionWebController;
use App\Http\Controllers\Web\TestWebController;

// ADMIN
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\AdminSimulacionController;
use App\Http\Controllers\Admin\AdminTestController;
use App\Http\Controllers\Admin\AdminLogController;
use App\Http\Controllers\Admin\AdminMaquinaController;
use App\Http\Controllers\Admin\AdminFlagController;

// IA Controller
use App\Http\Controllers\IAController;


// ======================================================================
// ROOT → LOGIN
// ======================================================================
Route::redirect('/', '/login');


// ======================================================================
// DASHBOARD Y PERFIL (USUARIO LOGUEADO)
// ======================================================================
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


// ======================================================================
// PANEL ADMIN (solo administradores)
// ======================================================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Usuarios
        Route::resource('usuarios', UsuarioController::class);

        // CRUD Simulaciones
        Route::resource('simulaciones', AdminSimulacionController::class)
            ->parameters(['simulaciones' => 'simulacion']);

        // Máquinas Admin
        Route::resource('maquinas', AdminMaquinaController::class)
            ->only(['index', 'show', 'destroy']);

        // Logs
        Route::resource('logs', AdminLogController::class)
            ->only(['index', 'show']);

        // Flags
        Route::get('simulaciones/{simulacion}/flags/create',
            [AdminFlagController::class, 'createFromSimulacion'])->name('simulaciones.flags.create');

        Route::post('simulaciones/{simulacion}/flags',
            [AdminFlagController::class, 'storeFromSimulacion'])->name('simulaciones.flags.store');

        Route::get('simulaciones/{simulacion}/flags/{flag}/edit',
            [AdminFlagController::class, 'editFromSimulacion'])->name('simulaciones.flags.edit');

        Route::put('simulaciones/{simulacion}/flags/{flag}',
            [AdminFlagController::class, 'updateFromSimulacion'])->name('simulaciones.flags.update');

        Route::delete('flags/{flag}',
            [AdminFlagController::class, 'destroy'])->name('flags.destroy');

        // Tests automáticos
        Route::resource('tests', AdminTestController::class)
            ->only(['index', 'destroy']);

        Route::get('simulaciones/{simulacion}/tests/create',
            [AdminTestController::class, 'createFromSimulacion'])->name('simulaciones.tests.create');

        Route::post('simulaciones/{simulacion}/tests',
            [AdminTestController::class, 'storeFromSimulacion'])->name('simulaciones.tests.store');

        Route::get('simulaciones/{simulacion}/tests/{test}/edit',
            [AdminTestController::class, 'editFromSimulacion'])->name('simulaciones.tests.edit');

        Route::put('simulaciones/{simulacion}/tests/{test}',
            [AdminTestController::class, 'updateFromSimulacion'])->name('simulaciones.tests.update');
    });


// ======================================================================
// SIMULACIONES - USUARIO
// ======================================================================
Route::middleware('auth')->group(function () {

    Route::get('/simulaciones', [SimulacionWebController::class, 'index'])
        ->name('simulaciones.index');

    Route::get('/simulaciones/{slug}', [SimulacionWebController::class, 'show'])
        ->name('simulaciones.show');

    Route::get('/simulaciones/{slug}/iniciar', [SimulacionWebController::class, 'iniciar'])
        ->name('simulaciones.iniciar');

    Route::get('/simulaciones/maquina/{maquina}', [SimulacionWebController::class, 'continuar'])
        ->name('simulaciones.continuar');

});


// ======================================================================
// IA - GENERADOR DE TESTS
// ======================================================================

// Formulario para generar test
Route::get('/tests/generar', function () {
    return view('user.tests.generar');
})->name('tests.generar');

// Generar test IA
Route::post('/tests/ia/generar', [IAController::class, 'generarTest'])
    ->name('tests.ia.generar');

// Resolver test IA
Route::post('/tests/ia/resolver', [IAController::class, 'resolver'])
    ->name('tests.ia.resolver');


// ======================================================================
// TESTS NORMALES DEL USUARIO
// ======================================================================
Route::middleware('auth')->group(function () {

    Route::get('/tests', [TestWebController::class, 'index'])
        ->name('tests.index');

    Route::get('/tests/{analisis}', [TestWebController::class, 'show'])
        ->name('tests.show');

    Route::post('/tests/{analisis}/responder', [TestWebController::class, 'responder'])
        ->name('tests.responder');

    Route::get('/tests/{analisis}/resultado', [TestWebController::class, 'resultado'])
        ->name('tests.resultado');

});


// ======================================================================
// DEBUG DOCKER (solo pruebas)
// ======================================================================
Route::get('/run-nginx', function () {
    return "<pre>" . shell_exec("docker run -d -p 3005:80 nginx:alpine 2>&1") . "</pre>";
});


// ======================================================================
// AUTH ROUTES
// ======================================================================
require __DIR__.'/auth.php';
