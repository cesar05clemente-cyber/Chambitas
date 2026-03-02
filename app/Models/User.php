<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios_sistema';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    const CREATED_AT = 'fecha_registro';
    const UPDATED_AT = null;

    /**
     * Se agrega 'password' al fillable aunque no esté en la tabla física.
     * Esto permite que el sistema de recuperación de Laravel "vea" el campo.
     */
    protected $fillable = [
        'nombre_completo',
        'email',
        'telefono_movil',
        'id_rol',
        'google_id',
        'avatar',
        'email_verified_at',
        'password', 
    ];

    protected $hidden = [
        'remember_token',
    ];

    /**
     * LOGICA PARA EVITAR EL ERROR 500:
     * Este "Setter" atrapa el intento de Laravel de guardar la contraseña.
     * En lugar de guardarlo en 'usuarios_sistema', lo manda a la tabla de credenciales.
     */
    public function setPasswordAttribute($value)
    {
        // Si el valor ya viene encriptado (por el controlador de Laravel), lo usamos.
        // Si no, lo encriptamos aquí.
        $password = Hash::needsRehash($value) ? Hash::make($value) : $value;

        if ($this->credenciales) {
            // Si ya tiene registro de credenciales, lo actualizamos
            $this->credenciales()->update(['password_hash' => $password]);
        } else {
            // Si es usuario de Google y no tiene registro en credenciales, se lo creamos de una vez
            $this->credenciales()->create([
                'password_hash' => $password,
                'id_usuario' => $this->id_usuario
            ]);
        }
    }

    /**
     * Obtiene la contraseña de la tabla vinculada para el Login.
     */
    public function getAuthPassword()
    {
        return $this->credenciales?->password_hash;
    }

    /**
     * Relación con la tabla de Credenciales (donde vive el password_hash)
     */
    public function credenciales(): HasOne
    {
        return $this->hasOne(CredencialesAcceso::class, 'id_usuario', 'id_usuario');
    }

    public function kycVerification(): HasOne
    {
        return $this->hasOne(\App\Models\ValidacionIdentidad::class, 'id_usuario', 'id_usuario');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'fecha_registro' => 'datetime',
        ];
    }

    /**
     * Conteo de mensajes no leídos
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