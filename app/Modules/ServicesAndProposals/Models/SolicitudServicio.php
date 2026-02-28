<?php

namespace App\Modules\ServicesAndProposals\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\CanalChat;

class SolicitudServicio extends Model
{
    use HasFactory;

    protected $table = 'solicitudes_servicio';
    protected $primaryKey = 'id_solicitud';
    public $timestamps = false; // Using custom fecha_creacion

    // Map custom timestamps
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_cliente_usuario',
        'id_categoria_servicio',
        'titulo_problema',
        'descripcion_detallada',
        'coordenada_latitud',
        'coordenada_longitud',
        'id_estatus_solicitud',
        'fecha_creacion',
        'id_tecnico_usuario',
    ];

    protected $casts = [
        'fecha_creacion' => 'datetime',
        'coordenada_latitud' => 'float',
        'coordenada_longitud' => 'float',
    ];

    // Relationships

    public function cliente()
    {
        return $this->belongsTo(User::class, 'id_cliente_usuario', 'id_usuario');
    }

    public function tecnico()
    {
        return $this->belongsTo(User::class, 'id_tecnico_usuario', 'id_usuario');
    }

    public function categoria()
    {
        return $this->belongsTo(CategoriaServicio::class, 'id_categoria_servicio', 'id_categoria');
    }

    public function estatus()
    {
        return $this->belongsTo(EstatusSolicitud::class, 'id_estatus_solicitud', 'id_estatus');
    }

    public function canal()
    {
        return $this->hasOne(CanalChat::class, 'id_solicitud', 'id_solicitud');
    }
}
