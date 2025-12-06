<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlagUsuario extends Model
{
    use HasFactory;

    protected $table = 'flags_usuario';

    protected $fillable = [
        'flag_id',
        'user_id',
        'maquina_id',
        'fecha_captura',
    ];

    protected $casts = [
        'fecha_captura' => 'datetime',
    ];

    public function flag()
    {
        return $this->belongsTo(Flag::class);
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
