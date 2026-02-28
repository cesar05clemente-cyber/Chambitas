<?php

namespace App\Modules\ServicesAndProposals\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaServicio extends Model
{
    use HasFactory;

    protected $table = 'catalogo_servicios_oficio';
    protected $primaryKey = 'id_categoria';
    public $timestamps = false;

    protected $fillable = [
        'nombre_servicio',
        'descripcion_general',
    ];

    public function solicitudes()
    {
        return $this->hasMany(SolicitudServicio::class, 'id_categoria_servicio', 'id_categoria');
    }
}
