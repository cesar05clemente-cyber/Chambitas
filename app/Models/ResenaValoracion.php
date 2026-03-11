<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;

class ResenaValoracion extends Model
{
    protected $table = 'resenas_y_valoraciones';
    protected $primaryKey = 'id_resena';
    public $timestamps = false;

    protected $fillable = [
        'id_solicitud',
        'id_tecnico_usuario',
        'id_cliente_evaluador',
        'tipo_evaluador',        // 'cliente' o 'chambeador'
        'puntuacion_estrellas',
        'comentario_feedback',
    ];

    // --- RELACIONES ---

    public function solicitud()
    {
        return $this->belongsTo(SolicitudServicio::class, 'id_solicitud', 'id_solicitud');
    }

    public function tecnico()
    {
        return $this->belongsTo(User::class, 'id_tecnico_usuario', 'id_usuario');
    }

    public function cliente()
    {
        return $this->belongsTo(User::class, 'id_cliente_evaluador', 'id_usuario');
    }

    // --- SCOPES ÚTILES ---

    /**
     * Reseñas donde el cliente evaluó al chambeador.
     */
    public function scopeDeCliente($query)
    {
        return $query->where('tipo_evaluador', 'cliente');
    }

    /**
     * Reseñas donde el chambeador evaluó al cliente.
     */
    public function scopeDeChambeador($query)
    {
        return $query->where('tipo_evaluador', 'chambeador');
    }
}