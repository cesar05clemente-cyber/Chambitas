<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class LogMensajeria extends Model
{
    use HasFactory;

    protected $table = 'log_mensajeria';
    protected $primaryKey = 'id_mensaje';
    public $timestamps = false; // La tabla tiene timestamp_envio

    protected $fillable = [
        'id_canal',
        'id_remitente_usuario',
        'cuerpo_mensaje',
        'timestamp_envio',
        'is_read',
    ];

    protected $casts = [
        'timestamp_envio' => 'datetime',
        'is_read' => 'boolean',
    ];

    // Relación con Canal
    public function canal()
    {
        return $this->belongsTo(CanalChat::class, 'id_canal', 'id_canal');
    }

    // Relación con Remitente
    public function remitente()
    {
        return $this->belongsTo(User::class, 'id_remitente_usuario', 'id_usuario');
    }
}
