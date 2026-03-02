<?php

namespace App\Modules\ServicesAndProposals\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstatusSolicitud extends Model
{
    use HasFactory;

    protected $table = 'estatus_solicitud_maestro';
    protected $primaryKey = 'id_estatus';
    public $timestamps = false; // Maestro table usually static

    protected $fillable = [
        'nombre_estatus',
    ];

    public function solicitudes()
    {
        return $this->hasMany(SolicitudServicio::class, 'id_estatus_solicitud', 'id_estatus');
    }
}
