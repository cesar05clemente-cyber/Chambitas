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
        Schema::create('apelacion_mensajes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_bloqueo')->constrained('log_bloqueo_usuarios')->onDelete('cascade');
            $table->foreignId('id_remitente')->constrained('usuarios_sistema', 'id_usuario')->onDelete('cascade');
            $table->text('cuerpo_mensaje');
            $table->boolean('is_admin')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apelacion_mensajes');
    }
};
