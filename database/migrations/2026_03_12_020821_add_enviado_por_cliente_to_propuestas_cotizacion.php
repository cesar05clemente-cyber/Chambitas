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
        Schema::table('propuestas_cotizacion', function (Blueprint $table) {
            $table->boolean('enviado_por_cliente')->default(false)->after('id_estatus_propuesta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('propuestas_cotizacion', function (Blueprint $table) {
            $table->dropColumn('enviado_por_cliente');
        });
    }
};
