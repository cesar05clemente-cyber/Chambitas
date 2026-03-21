<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApelacionMensaje extends Model
{
    use HasFactory;

    protected $table = 'apelacion_mensajes';

    protected $fillable = [
        'id_bloqueo',
        'id_remitente',
        'cuerpo_mensaje',
        'is_admin'
    ];

    protected $casts = [
        'is_admin' => 'boolean',
    ];

    public function bloqueo()
    {
        return $this->belongsTo(LogBloqueoUsuario::class, 'id_bloqueo');
    }

    public function remitente()
    {
        return $this->belongsTo(User::class, 'id_remitente', 'id_usuario');
    }
}
