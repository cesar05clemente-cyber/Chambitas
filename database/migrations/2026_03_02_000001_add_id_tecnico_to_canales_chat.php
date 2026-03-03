<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('canales_chat', function (Blueprint $table) {
            // Agregar columna para identificar con qué chambeador es el canal
            if (!Schema::hasColumn('canales_chat', 'id_tecnico_usuario')) {
                $table->unsignedBigInteger('id_tecnico_usuario')->nullable()->after('id_solicitud');
                $table->foreign('id_tecnico_usuario')
                      ->references('id_usuario')
                      ->on('usuarios_sistema')
                      ->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('canales_chat', function (Blueprint $table) {
            if (Schema::hasColumn('canales_chat', 'id_tecnico_usuario')) {
                $table->dropForeign(['id_tecnico_usuario']);
                $table->dropColumn('id_tecnico_usuario');
            }
        });
    }
};