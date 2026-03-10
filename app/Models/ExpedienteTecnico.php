<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpedienteTecnico extends Model
{
    use HasFactory;

    protected $table = 'expediente_tecnico';
    protected $primaryKey = 'id_expediente';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'biografia_profesional',
        'anos_experiencia',
        'promedio_estrellas',
        'disponibilidad_inmediata',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
}
