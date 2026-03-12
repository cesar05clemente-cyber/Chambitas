<?php

namespace App\Modules\ServicesAndProposals\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class PropuestaCotizacion extends Model
{
    use HasFactory;

    protected $table = 'propuestas_cotizacion';
    protected $primaryKey = 'id_propuesta';
    public $timestamps = false; // Based on migration, no timestamps columns

    protected $fillable = [
        'id_solicitud',
        'id_tecnico_usuario',
        'monto_presupuestado',
        'comentario_propuesta',
        'id_estatus_propuesta',
        'enviado_por_cliente',
    ];

    public function solicitud()
    {
        return $this->belongsTo(SolicitudServicio::class, 'id_solicitud', 'id_solicitud');
    }

    public function tecnico()
    {
        return $this->belongsTo(User::class, 'id_tecnico_usuario', 'id_usuario');
    }
}
