<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;

class CanalChat extends Model
{
    use HasFactory;

    protected $table = 'canales_chat';
    protected $primaryKey = 'id_canal';
    public $timestamps = false; // La tabla solo tiene fecha_creacion, no updated_at

    protected $fillable = [
        'id_solicitud',
        'id_tecnico_usuario',
        'id_cliente_usuario',
        'fecha_creacion',
    ];

    protected $casts = [
        'fecha_creacion' => 'datetime',
    ];

    // Relación con Solicitud
    public function solicitud()
    {
        return $this->belongsTo(SolicitudServicio::class, 'id_solicitud', 'id_solicitud');
    }

    public function cliente()
    {
        return $this->belongsTo(User::class, 'id_cliente_usuario', 'id_usuario');
    }

    // Relación con Mensajes
    public function mensajes()
    {
        return $this->hasMany(LogMensajeria::class, 'id_canal', 'id_canal');
    }
}
