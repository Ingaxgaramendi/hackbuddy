<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_dashboard_admin()");
        $stmt->execute();

        // 🔥 1️⃣ Primer resultset → usuariosCount
        $usuariosCount = $stmt->fetch(\PDO::FETCH_OBJ)->usuariosCount ?? 0;
        $stmt->nextRowset();

        // 🔥 2️⃣ Segundo → simulacionesCount
        $simulacionesCount = $stmt->fetch(\PDO::FETCH_OBJ)->simulacionesCount ?? 0;
        $stmt->nextRowset();

        // 🔥 3️⃣ Tercero → maquinasActivas
        $maquinasActivas = $stmt->fetch(\PDO::FETCH_OBJ)->maquinasActivas ?? 0;
        $stmt->nextRowset();

        // 🔥 4️⃣ Cuarto → testsCount
        $testsCount = $stmt->fetch(\PDO::FETCH_OBJ)->testsCount ?? 0;
        $stmt->nextRowset();


$ultimosUsuarios = $stmt->fetchAll(\PDO::FETCH_OBJ);
foreach ($ultimosUsuarios as $u) {
    $u->created_at = Carbon::parse($u->created_at);
}
$stmt->nextRowset();

// 6️⃣ Últimas simulaciones
$ultimasSimulaciones = $stmt->fetchAll(\PDO::FETCH_OBJ);
foreach ($ultimasSimulaciones as $s) {
    $s->created_at = Carbon::parse($s->created_at);
}
$stmt->nextRowset();

// 7️⃣ Logs recientes
$logs = $stmt->fetchAll(\PDO::FETCH_OBJ);
foreach ($logs as $l) {
    $l->created_at = Carbon::parse($l->created_at);
}

        return view('admin.dashboard', [
            'usuariosCount'        => $usuariosCount,
            'simulacionesCount'    => $simulacionesCount,
            'maquinasActivas'      => $maquinasActivas,
            'testsCount'           => $testsCount,
            'ultimosUsuarios'      => $ultimosUsuarios,
            'ultimasSimulaciones'  => $ultimasSimulaciones,
            'logs'                 => $logs,
        ]);
    }


}
