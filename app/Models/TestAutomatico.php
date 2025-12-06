<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestAutomatico extends Model
{
    use HasFactory;

    protected $table = 'tests_automaticos';

    protected $fillable = [
        'simulacion_id',
        'nombre',
        'descripcion',
        'tipo_test',
        'script',
        'resultado_esperado',
        'puntos',
    ];

    public function simulacion()
    {
        return $this->belongsTo(Simulacion::class);
    }

    public function resultados()
    {
        return $this->hasMany(ResultadoTest::class, 'test_id');
    }
}