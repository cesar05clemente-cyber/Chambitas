<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReporteUsuario extends Model
{
    use HasFactory;

    protected $table = 'reportes_usuarios';
    protected $primaryKey = 'id_reporte';

    protected $fillable = [
        'id_reportador',
        'id_reportado',
        'id_solicitud',
        'categoria',
        'descripcion',
        'estado',
        'resolucion',
        'id_admin_revisor'
    ];

    public function reportador()
    {
        return $this->belongsTo(User::class, 'id_reportador', 'id_usuario');
    }

    public function reportado()
    {
        return $this->belongsTo(User::class, 'id_reportado', 'id_usuario');
    }

    public function adminRevisor()
    {
        return $this->belongsTo(User::class, 'id_admin_revisor', 'id_usuario');
    }

    public function solicitud()
    {
        // Asumiendo que existe un modelo SolicitudServicio o similar
        return $this->belongsTo(ExpedienteTecnico::class, 'id_solicitud', 'id_solicitud');
    }
}
