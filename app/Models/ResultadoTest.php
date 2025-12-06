<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultadoTest extends Model
{
    use HasFactory;

    protected $table = 'resultados_tests';

    protected $fillable = [
        'test_id',
        'maquina_id',
        'user_id',
        'resultado_obtenido',
        'estado',
        'puntos_obtenidos',
        'ejecutado_en',
    ];

    protected $casts = [
        'ejecutado_en' => 'datetime',
        'puntos_obtenidos' => 'integer',
    ];

    public function test()
    {
        return $this->belongsTo(TestAutomatico::class);
    }

    public function machine()
    {
        return $this->belongsTo(Maquina::class, 'maquina_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
