<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'usuarios_sistema';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false; // Typically these legacy tables might have custom timestamps or none. Checking schema dump: fecha_registro exists.

    // Map timestamps if needed, or handle manually.
    const CREATED_AT = 'fecha_registro';
    const UPDATED_AT = null; // No updated_at field in dumped schema for usuarios_sistema

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre_completo',
        'email',
        'telefono_movil',
        'id_rol',
        'google_id',
        'avatar',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'remember_token',
    ];

    /**
     * Get the password for the user.
     * Overridden because password is in a separate table.
     */
    public function getAuthPassword()
    {
        return $this->credenciales?->password_hash;
    }

    /**
     * Relationship with Credentials
     */
    public function credenciales(): HasOne
    {
        return $this->hasOne(CredencialesAcceso::class, 'id_usuario', 'id_usuario');
    }

    /**
     * Relationship with KYC Verification
     */
    public function kycVerification(): HasOne
    {
        return $this->hasOne(\App\Models\ValidacionIdentidad::class, 'id_usuario', 'id_usuario');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'fecha_registro' => 'datetime',
        ];
    }
    /**
 * Cuenta el total de mensajes no leídos para el usuario actual.
 */
public function mensajesNoLeidosCount()
{
    return \App\Models\LogMensajeria::where('is_read', false)
        ->where('id_remitente_usuario', '!=', $this->id_usuario)
        ->whereHas('canal.solicitud', function($query) {
            $query->where('id_cliente_usuario', $this->id_usuario)
                  ->orWhere('id_tecnico_usuario', $this->id_usuario);
        })->count();
}
}
