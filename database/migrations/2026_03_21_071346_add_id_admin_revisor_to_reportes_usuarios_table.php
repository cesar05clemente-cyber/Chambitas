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
        Schema::table('reportes_usuarios', function (Blueprint $table) {
            $table->unsignedBigInteger('id_admin_revisor')->nullable()->after('resolucion');
            $table->foreign('id_admin_revisor')->references('id_usuario')->on('usuarios_sistema')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reportes_usuarios', function (Blueprint $table) {
            $table->dropForeign(['id_admin_revisor']);
            $table->dropColumn('id_admin_revisor');
        });
    }
};
