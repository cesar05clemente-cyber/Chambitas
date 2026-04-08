<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Hash;
use App\Models\CredencialesAcceso;
use Illuminate\Contracts\Auth\MustVerifyEmail; // ✅ AGREGADO

class User extends Authenticatable implements MustVerifyEmail // ✅ MODIFICADO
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
        'oficio',
        'avatar',
        'descripcion',
        'ubicacion_nombre',
        'coordenada_latitud',
        'coordenada_longitud',
        'id_rol',
        'google_id',
        'email_verified_at',
        'is_blocked',
        'motivo_bloqueo',
    ];

    protected $hidden = [
        'remember_token',
    ];

    /**
     * Define el nombre de la columna de identificación para Laravel.
     */
    public function getAuthPasswordName()
    {
        return 'password';
    }

    /**
     * LOGICA PARA EVITAR EL ERROR 500:
     * Este "Setter" atrapa el intento de Laravel de guardar la contraseña.
     */
    public function setPasswordAttribute($value)
    {
        $password = Hash::needsRehash($value) ? Hash::make($value) : $value;

        // IMPORTANTE: No guardar en $this->attributes['password'] ya que la columna no existe en DB.

        // Si el usuario ya existe, sincronizamos con la tabla de credenciales
        if ($this->exists) {
            CredencialesAcceso::updateOrCreate(
                ['id_usuario' => $this->id_usuario],
                ['password_hash' => $password]
            );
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

    public function expediente(): HasOne
    {
        return $this->hasOne(\App\Models\ExpedienteTecnico::class, 'id_usuario', 'id_usuario');
    }

    /**
     * Todos los técnico_oficios del chambeador (pivot id_usuario → id_categoria).
     */
    public function oficios()
    {
        return $this->hasMany(\App\Models\TecnicoOficio::class, 'id_usuario', 'id_usuario');
    }

    /**
     * Categorías de servicio del chambeador (a través de tecnico_oficios).
     */
    public function categorias()
    {
        return $this->hasManyThrough(
            \App\Modules\ServicesAndProposals\Models\CategoriaServicio::class,
            \App\Models\TecnicoOficio::class,
            'id_usuario',       // FK en tecnico_oficios → usuarios_sistema
            'id_categoria',     // FK en catalogo_servicios_oficio → tecnico_oficios
            'id_usuario',       // PK en usuarios_sistema
            'id_categoria'      // FK local en tecnico_oficios → catalogo_servicios_oficio
        );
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
            ->whereHas('canal.solicitud', function ($query) {
                $query->where('id_cliente_usuario', $this->id_usuario)
                    ->orWhere('id_tecnico_usuario', $this->id_usuario);
            })->count();
    }

    public function bloqueos()
    {
        return $this->hasMany(\App\Models\LogBloqueoUsuario::class, 'id_usuario', 'id_usuario');
    }

    public function latestBloqueo()
    {
        return $this->hasOne(\App\Models\LogBloqueoUsuario::class, 'id_usuario', 'id_usuario')->latestOfMany('created_at');
    }

    public function advertencias()
    {
        return $this->hasMany(\App\Models\LogAdvertenciaUsuario::class, 'id_usuario', 'id_usuario');
    }

    public function strikesCount()
    {
        return $this->advertencias()->count();
    }

    /**
     * Reseñas recibidas por el técnico (donde fue evaluado por un cliente)
     */
    public function resenasRecibidas()
    {
        return $this->hasMany(\App\Models\ResenaValoracion::class, 'id_tecnico_usuario', 'id_usuario')
            ->where('tipo_evaluador', 'cliente');
    }
}