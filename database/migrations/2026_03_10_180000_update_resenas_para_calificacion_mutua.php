<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    /**
     * Modifica resenas_y_valoraciones para soportar calificación mutua.
     *
     * Usamos SQL directo porque MySQL requiere un orden estricto:
     *  1. Soltar FK (que bloquea el índice)
     *  2. Soltar índice UNIQUE simple
     *  3. Agregar columna tipo_evaluador
     *  4. Recrear FK
     *  5. Crear UNIQUE compuesto (id_solicitud + tipo_evaluador)
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('resenas_y_valoraciones', function (Blueprint $table) {
                $table->dropUnique('resenas_y_valoraciones_id_solicitud_unique');
                $table->string('tipo_evaluador')->default('cliente')->after('id_cliente_evaluador');
                $table->unique(['id_solicitud', 'tipo_evaluador'], 'unique_resena_por_solicitud_y_rol');
            });
            return;
        }

        // 1. Soltar la FK que usa el índice UNIQUE como soporte
        DB::statement('ALTER TABLE resenas_y_valoraciones DROP FOREIGN KEY resenas_y_valoraciones_id_solicitud_foreign');

        // 2. Soltar el índice UNIQUE simple (ya sin FK bloqueándolo)
        DB::statement('ALTER TABLE resenas_y_valoraciones DROP INDEX resenas_y_valoraciones_id_solicitud_unique');

        // 3. Agregar columna tipo_evaluador
        DB::statement("ALTER TABLE resenas_y_valoraciones ADD COLUMN tipo_evaluador ENUM('cliente','chambeador') NOT NULL DEFAULT 'cliente' AFTER id_cliente_evaluador");

        // 4. Recrear la FK sobre id_solicitud
        DB::statement('ALTER TABLE resenas_y_valoraciones ADD CONSTRAINT resenas_y_valoraciones_id_solicitud_foreign FOREIGN KEY (id_solicitud) REFERENCES solicitudes_servicio(id_solicitud) ON DELETE SET NULL');

        // 5. UNIQUE compuesto: máximo 2 reseñas por solicitud (una por rol)
        DB::statement('ALTER TABLE resenas_y_valoraciones ADD UNIQUE KEY unique_resena_por_solicitud_y_rol (id_solicitud, tipo_evaluador)');
    }

    /**
     * Revierte todos los cambios en orden inverso.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('resenas_y_valoraciones', function (Blueprint $table) {
                $table->dropUnique('unique_resena_por_solicitud_y_rol');
                $table->dropColumn('tipo_evaluador');
                $table->unique('id_solicitud', 'resenas_y_valoraciones_id_solicitud_unique');
            });
            return;
        }

        // 1. Soltar FK y UNIQUE compuesto
        DB::statement('ALTER TABLE resenas_y_valoraciones DROP FOREIGN KEY resenas_y_valoraciones_id_solicitud_foreign');
        DB::statement('ALTER TABLE resenas_y_valoraciones DROP INDEX unique_resena_por_solicitud_y_rol');

        // 2. Soltar columna tipo_evaluador
        DB::statement('ALTER TABLE resenas_y_valoraciones DROP COLUMN tipo_evaluador');

        // 3. Restaurar UNIQUE simple original
        DB::statement('ALTER TABLE resenas_y_valoraciones ADD UNIQUE KEY resenas_y_valoraciones_id_solicitud_unique (id_solicitud)');

        // 4. Restaurar FK original
        DB::statement('ALTER TABLE resenas_y_valoraciones ADD CONSTRAINT resenas_y_valoraciones_id_solicitud_foreign FOREIGN KEY (id_solicitud) REFERENCES solicitudes_servicio(id_solicitud) ON DELETE SET NULL');
    }
};