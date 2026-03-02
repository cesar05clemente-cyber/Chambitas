<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            if (!Schema::hasColumn('usuarios_sistema', 'descripcion')) {
                $table->text('descripcion')->nullable()->after('avatar');
            }
            if (!Schema::hasColumn('usuarios_sistema', 'ubicacion_nombre')) {
                $table->string('ubicacion_nombre', 200)->nullable()->after('descripcion');
            }
            if (!Schema::hasColumn('usuarios_sistema', 'coordenada_latitud')) {
                $table->decimal('coordenada_latitud', 10, 7)->nullable()->after('ubicacion_nombre');
            }
            if (!Schema::hasColumn('usuarios_sistema', 'coordenada_longitud')) {
                $table->decimal('coordenada_longitud', 10, 7)->nullable()->after('coordenada_latitud');
            }
        });
    }

    public function down(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            $table->dropColumn(['descripcion', 'ubicacion_nombre', 'coordenada_latitud', 'coordenada_longitud']);
        });
    }
};
