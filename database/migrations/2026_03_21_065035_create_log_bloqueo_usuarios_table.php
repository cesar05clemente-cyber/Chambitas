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
        Schema::create('log_bloqueo_usuarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuario')->index();
            $table->unsignedBigInteger('id_admin')->index();
            $table->string('categoria_bloqueo')->default('Otro');
            $table->text('motivo_detallado')->nullable();
            $table->string('estado_apelacion')->default('ninguna');
            $table->text('motivo_desbloqueo')->nullable();
            $table->timestamps();
            
            // Foreign keys if necessary (assuming usuarios_sistema exists)
            // No strict constraint here to prevent drops, purely indexed.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_bloqueo_usuarios');
    }
};
