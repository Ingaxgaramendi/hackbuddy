<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flag extends Model
{
    use HasFactory;

    protected $table = 'flags';

    protected $fillable = [
        'simulacion_id',
        'titulo',
        'descripcion',
        'puntos',
    ];

    public function simulacion()
    {
        return $this->belongsTo(Simulacion::class);
    }

    public function captured()
    {
        return $this->hasMany(FlagUsuario::class);
    }
}