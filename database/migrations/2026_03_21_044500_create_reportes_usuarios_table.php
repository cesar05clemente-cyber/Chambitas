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
        Schema::create('reportes_usuarios', function (Blueprint $table) {
            $table->id('id_reporte');
            $table->unsignedBigInteger('id_reportador');
            $table->unsignedBigInteger('id_reportado');
            $table->unsignedBigInteger('id_solicitud')->nullable(); // Contexto del trabajo si aplica
            $table->string('categoria');
            $table->text('descripcion')->nullable();
            $table->enum('estado', ['pendiente', 'resuelto', 'desestimado'])->default('pendiente');
            $table->text('resolucion')->nullable();
            $table->timestamps();

            // Llaves foráneas
            $table->foreign('id_reportador')->references('id_usuario')->on('usuarios_sistema')->onDelete('cascade');
            $table->foreign('id_reportado')->references('id_usuario')->on('usuarios_sistema')->onDelete('cascade');
            // Nota: id_solicitud depende de tu tabla de solicitudes (ej: solicitudes_servicio)
            // Si no estás seguro del nombre exacto de la tabla de solicitudes, se puede dejar sin FK
            // o ajustarla según el proyecto real (por ahora se deja genérica)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportes_usuarios');
    }
};
