<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalisisSimulacion extends Model
{
    use HasFactory;

    protected $table = 'analisis_simulacion';

    protected $fillable = [
        'maquina_id',
        'user_id',
        'resumen_ia',
        'fortalezas',
        'debilidades',
        'recomendaciones',
        'riesgo_global',
        'puntuacion_final',
    ];

    protected $casts = [
        'puntuacion_final' => 'integer',
    ];

    // Relaciones
    public function machine()
    {
        return $this->belongsTo(Maquina::class, 'maquina_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function preguntas()
    {
        return $this->hasMany(PreguntaPostSimulacion::class, 'analisis_id');
    }
}
