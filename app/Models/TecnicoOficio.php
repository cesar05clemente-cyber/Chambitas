<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TecnicoOficio extends Model
{
    protected $table    = 'tecnico_oficios';
    protected $primaryKey = 'id_tecnico_oficio';
    public    $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_categoria',
        'anos_experiencia',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    public function categoria()
    {
        return $this->belongsTo(
            \App\Modules\ServicesAndProposals\Models\CategoriaServicio::class,
            'id_categoria',
            'id_categoria'
        );
    }
}
