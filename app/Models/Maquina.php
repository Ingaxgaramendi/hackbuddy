<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maquina extends Model
{
    use HasFactory;

    protected $table = 'maquinas';

    protected $fillable = [
        'codigo',
        'simulacion_id',
        'user_id',
        'puerto_app',
        'nombre_container',
        'url_acceso',
        'estado',
        'puerto',
        'fecha_inicio',
        'fecha_fin',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function simulacion()
    {
        return $this->belongsTo(Simulacion::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function flagsUsuario()
    {
        return $this->hasMany(FlagUsuario::class, 'maquina_id');
    }

    public function logs()
    {
        return $this->hasMany(LogWeb::class, 'maquina_id');
    }

    public function ataques()
    {
        return $this->hasMany(AtaqueGenerado::class, 'maquina_id');
    }

    public function resultadosTests()
    {
        return $this->hasMany(ResultadoTest::class, 'maquina_id');
    }
}
