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
    public $timestamps = false; // Usamos fecha_creacion personalizada

    // Mapeo de timestamps personalizados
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

    // --- RELACIONES ---

    /**
     * Relación con el Cliente que creó la solicitud.
     */
    public function cliente()
    {
        return $this->belongsTo(User::class, 'id_cliente_usuario', 'id_usuario');
    }

    /**
     * Relación con el Técnico asignado oficialmente.
     * Nota: Este campo suele ser NULL durante la negociación.
     */
    public function tecnico()
    {
        return $this->belongsTo(User::class, 'id_tecnico_usuario', 'id_usuario');
    }

    /**
     * RELACIÓN AGREGADA: Permite buscar todas las propuestas enviadas.
     * Vital para que el Chambeador vea sus chats en fase de negociación.
     */
    public function propuestas()
    {
        return $this->hasMany(PropuestaCotizacion::class, 'id_solicitud', 'id_solicitud');
    }

    /**
     * Relación con la Categoría del servicio.
     */
    public function categoria()
    {
        return $this->belongsTo(CategoriaServicio::class, 'id_categoria_servicio', 'id_categoria');
    }

    /**
     * Relación con el Estatus actual de la solicitud.
     */
    public function estatus()
    {
        return $this->belongsTo(EstatusSolicitud::class, 'id_estatus_solicitud', 'id_estatus');
    }

    /**
     * Relación con el Canal de Chat vinculado a esta solicitud.
     */
    public function canal()
    {
        return $this->hasOne(CanalChat::class, 'id_solicitud', 'id_solicitud');
    }
}