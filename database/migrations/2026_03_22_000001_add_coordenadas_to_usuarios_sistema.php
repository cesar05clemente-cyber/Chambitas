<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega coordenada_latitud y coordenada_longitud a usuarios_sistema.
     * Verifica si ya existen antes de crearlas para evitar errores en
     * servidores donde fueron agregadas manualmente.
     */
    public function up(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            if (!Schema::hasColumn('usuarios_sistema', 'coordenada_latitud')) {
                $table->decimal('coordenada_latitud', 10, 8)->nullable()->after('ubicacion_nombre');
            }
            if (!Schema::hasColumn('usuarios_sistema', 'coordenada_longitud')) {
                $table->decimal('coordenada_longitud', 11, 8)->nullable()->after('coordenada_latitud');
            }
        });
    }

    public function down(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            if (Schema::hasColumn('usuarios_sistema', 'coordenada_latitud')) {
                $table->dropColumn('coordenada_latitud');
            }
            if (Schema::hasColumn('usuarios_sistema', 'coordenada_longitud')) {
                $table->dropColumn('coordenada_longitud');
            }
        });
    }
};