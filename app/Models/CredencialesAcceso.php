<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CredencialesAcceso extends Model
{
    use HasFactory;

    protected $table = 'credenciales_acceso';
    protected $primaryKey = 'id_acceso';
    public $timestamps = false; // This table doesn't have created_at/updated_at by default in schema dump

    protected $fillable = [
        'id_usuario',
        'password_hash',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
}
