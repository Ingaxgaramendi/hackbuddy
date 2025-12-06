<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Simulacion extends Model
{
    use HasFactory;

    protected $table = 'simulaciones';

    protected $fillable = [
        'titulo',
        'slug',
        'tipo',
        'categoria',
        'descripcion',
        'nivel',
        'puntaje_maximo',
        'contenido_teorico',
        'imagen',
        'usa_vm',
        'docker_image',
    ];

    protected $casts = [
        'usa_vm' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Slug automático al crear / actualizar
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {

            // Si el usuario no escribió slug manualmente
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->titulo);
            }

            // Si existe otra simulación con el mismo slug → generar único
            $originalSlug = $model->slug;
            $i = 1;

            while (Simulacion::where('slug', $model->slug)
                    ->where('id', '!=', $model->id)->exists()
            ) {
                $model->slug = $originalSlug . '-' . $i;
                $i++;
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relaciones
    |--------------------------------------------------------------------------
    */

    public function flags()
    {
        return $this->hasMany(Flag::class);
    }

    public function tests()
    {
        return $this->hasMany(TestAutomatico::class);
    }

    public function machines()
    {
        return $this->hasMany(Maquina::class);
    }
}