<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtaqueGenerado extends Model
{
    use HasFactory;

    protected $table = 'ataques_generados';

    protected $fillable = [
        'maquina_id',
        'tipo',
        'payload',
        'impacto',
        'ejecutado_en',
    ];

    protected $casts = [
        'ejecutado_en' => 'datetime',
    ];

    public function machine()
    {
        return $this->belongsTo(Maquina::class, 'maquina_id');
    }
}
