<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogWeb extends Model
{
    use HasFactory;

    protected $table = 'logs_web';

    protected $fillable = [
        'maquina_id',
        'ip_origen',
        'metodo',
        'endpoint',
        'payload',
        'status_code',
        'timestamp_log',
    ];

    protected $casts = [
        'timestamp_log' => 'datetime',
    ];

    public function machine()
    {
        return $this->belongsTo(Maquina::class, 'maquina_id');
    }
}
