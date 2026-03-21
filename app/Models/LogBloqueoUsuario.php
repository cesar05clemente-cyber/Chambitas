<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogBloqueoUsuario extends Model
{
    use HasFactory;

    protected $table = 'log_bloqueo_usuarios';

    protected $fillable = [
        'id_usuario',
        'id_admin',
        'categoria_bloqueo',
        'motivo_detallado',
        'estado_apelacion',
        'motivo_desbloqueo'
    ];

    public function usuario()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_usuario', 'id_usuario');
    }

    public function admin()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_admin', 'id_usuario');
    }

    public function mensajes()
    {
        return $this->hasMany(ApelacionMensaje::class, 'id_bloqueo');
    }
}
