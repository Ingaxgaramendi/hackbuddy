<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreguntaPostSimulacion extends Model
{
    use HasFactory;

    protected $table = 'preguntas_post_simulacion';

    protected $fillable = [
        'analisis_id',
        'pregunta',
        'opciones',
        'respuesta_correcta',
        'respuesta_usuario',
        'estado',
    ];

    protected $casts = [
        'opciones' => 'array', 
    ];

    public function analisis()
    {
        return $this->belongsTo(AnalisisSimulacion::class, 'analisis_id');
    }
}