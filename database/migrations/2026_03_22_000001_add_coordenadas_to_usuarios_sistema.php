<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega coordenada_latitud y coordenada_longitud a usuarios_sistema.
     * Necesarias para guardar la ubicación GPS del usuario en su perfil.
     */
    public function up(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            $table->decimal('coordenada_latitud', 10, 8)->nullable()->after('ubicacion_nombre');
            $table->decimal('coordenada_longitud', 11, 8)->nullable()->after('coordenada_latitud');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            $table->dropColumn(['coordenada_latitud', 'coordenada_longitud']);
        });
    }
};