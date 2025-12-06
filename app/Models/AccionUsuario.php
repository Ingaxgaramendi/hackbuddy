<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccionUsuario extends Model
{
    protected $fillable = [
        'user_id',
        'maquina_id',
        'accion',
        'descripcion',
        'resultado'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function maquina()
    {
        return $this->belongsTo(Maquina::class);
    }
}