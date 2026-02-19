<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValidacionIdentidad extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $table = 'validacion_identidad_kyc';
    protected $primaryKey = 'id_verificacion';
    public $timestamps = false; 

    protected $fillable = [
        'id_usuario',
        'documento_tipo',
        'archivo_url',
        'id_estatus_validacion',
        'fecha_subida'
    ];

    protected $casts = [
        'fecha_subida' => 'datetime',
    ];
}
