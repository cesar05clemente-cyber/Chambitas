<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAdvertenciaUsuario extends Model
{
    use HasFactory;

    protected $table = 'log_advertencia_usuarios';

    protected $fillable = [
        'id_usuario',
        'id_admin',
        'categoria_advertencia',
        'motivo_detallado',
    ];

    public function usuario()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_usuario', 'id_usuario');
    }

    public function admin()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_admin', 'id_usuario');
    }
}
