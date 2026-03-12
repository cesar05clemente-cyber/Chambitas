<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('canales_chat', function (Blueprint $table) {
            if (!Schema::hasColumn('canales_chat', 'id_cliente_usuario')) {
                $table->unsignedBigInteger('id_cliente_usuario')->nullable()->after('id_canal');
                $table->foreign('id_cliente_usuario')
                      ->references('id_usuario')
                      ->on('usuarios_sistema')
                      ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('canales_chat', function (Blueprint $table) {
            if (Schema::hasColumn('canales_chat', 'id_cliente_usuario')) {
                $table->dropForeign(['id_cliente_usuario']);
                $table->dropColumn('id_cliente_usuario');
            }
        });
    }
};
