<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertaSeguridad extends Model
{
    protected $table = 'alertas_seguridad';

    protected $fillable = [
        'maquina_id',
        'tipo',
        'descripcion',
        'nivel',
        'estado',
        'detectado_en',
        'resuelto_en',
    ];

    protected $casts = [
        'detectado_en' => 'datetime',
        'resuelto_en'  => 'datetime',
    ];

    public function maquina()
    {
        return $this->belongsTo(Maquina::class, 'maquina_id');
    }
}
