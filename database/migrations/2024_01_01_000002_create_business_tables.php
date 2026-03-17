<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Catálogos (Sin dependencias)
        
        // catalogo_servicios_oficio
        if (!Schema::hasTable('catalogo_servicios_oficio')) {
            Schema::create('catalogo_servicios_oficio', function (Blueprint $table) {
                $table->id('id_categoria'); // UNSIGNED BIGINT
                $table->string('nombre_servicio', 150);
                $table->string('descripcion_general', 255)->nullable();
            });

            // Seed Data
            DB::table('catalogo_servicios_oficio')->insert([
                ['nombre_servicio' => 'Plomeria', 'descripcion_general' => 'Reparación de tuberías, fugas y grifos.'],
                ['nombre_servicio' => 'Electricidad', 'descripcion_general' => 'Instalaciones eléctricas, reparación de cortos.'],
                ['nombre_servicio' => 'Carpinteria', 'descripcion_general' => 'Fabricación y reparación de muebles de madera.'],
                ['nombre_servicio' => 'Albañileria', 'descripcion_general' => 'Construcción y reparación de muros y pisos.'],
                ['nombre_servicio' => 'Pintura', 'descripcion_general' => 'Pintura de interiores y exteriores.'],
                ['nombre_servicio' => 'Jardineria', 'descripcion_general' => 'Mantenimiento de jardines y áreas verdes.'],
                ['nombre_servicio' => 'Limpieza', 'descripcion_general' => 'Limpieza general de hogares y oficinas.'],
                ['nombre_servicio' => 'Mecanica', 'descripcion_general' => 'Reparación de vehículos.'],
                ['nombre_servicio' => 'Tecnologia', 'descripcion_general' => 'Reparación de computadoras y redes.'],
                ['nombre_servicio' => 'Herreria', 'descripcion_general' => 'Trabajos en metal, puertas y ventanas.'],
                ['nombre_servicio' => 'Cerrajeria', 'descripcion_general' => 'Apertura de chapas y duplicado de llaves.'],
            ]);
        }

        // estatus_cotizacion_maestro
        if (!Schema::hasTable('estatus_cotizacion_maestro')) {
            Schema::create('estatus_cotizacion_maestro', function (Blueprint $table) {
                $table->id('id_estatus');
                $table->string('nombre_estatus', 50)->nullable();
            });

            DB::table('estatus_cotizacion_maestro')->insert([
                ['nombre_estatus' => 'Pendiente'],
                ['nombre_estatus' => 'Aceptada'],
                ['nombre_estatus' => 'Rechazada'],
                ['nombre_estatus' => 'Modificada'],
            ]);
        }

        // estatus_solicitud_maestro
        if (!Schema::hasTable('estatus_solicitud_maestro')) {
            Schema::create('estatus_solicitud_maestro', function (Blueprint $table) {
                $table->id('id_estatus');
                $table->string('nombre_estatus', 50)->nullable();
            });

             DB::table('estatus_solicitud_maestro')->insert([
                ['nombre_estatus' => 'Pendiente'],
                ['nombre_estatus' => 'Activa'],
                ['nombre_estatus' => 'En Proceso'],
                ['nombre_estatus' => 'Completada'],
                ['nombre_estatus' => 'Cancelada'],
            ]);
        }

        // planes_suscripcion
        if (!Schema::hasTable('planes_suscripcion')) {
            Schema::create('planes_suscripcion', function (Blueprint $table) {
                $table->id('id_plan');
                $table->string('nombre_plan', 100)->nullable();
                $table->string('descripcion', 255)->nullable();
                $table->decimal('precio_mensual', 10, 2)->nullable();
            });

            DB::table('planes_suscripcion')->insert([
                ['nombre_plan' => 'Básico', 'descripcion' => 'Acceso limitado a servicios.', 'precio_mensual' => 0.00],
                ['nombre_plan' => 'Premium', 'descripcion' => 'Acceso ilimitado y prioridad.', 'precio_mensual' => 199.00],
            ]);
        }

        // 2. Tablas Principales

        // expediente_tecnico
        if (!Schema::hasTable('expediente_tecnico')) {
            Schema::create('expediente_tecnico', function (Blueprint $table) {
                $table->id('id_expediente');
                $table->unsignedBigInteger('id_usuario')->unique()->nullable();
                $table->text('biografia_profesional')->nullable();
                $table->integer('anos_experiencia')->nullable();
                $table->float('promedio_estrellas')->default(0);
                $table->boolean('disponibilidad_inmediata')->default(1);

                $table->foreign('id_usuario')->references('id_usuario')->on('usuarios_sistema')->onDelete('cascade');
            });
        }

        // tecnico_oficios
        if (!Schema::hasTable('tecnico_oficios')) {
            Schema::create('tecnico_oficios', function (Blueprint $table) {
                $table->id('id_tecnico_oficio');
                $table->unsignedBigInteger('id_usuario')->nullable();
                $table->unsignedBigInteger('id_categoria')->nullable();
                $table->integer('anos_experiencia')->nullable();

                $table->foreign('id_usuario')->references('id_usuario')->on('usuarios_sistema');
                $table->foreign('id_categoria')->references('id_categoria')->on('catalogo_servicios_oficio');
            });
        }

        // solicitudes_servicio
        if (!Schema::hasTable('solicitudes_servicio')) {
            Schema::create('solicitudes_servicio', function (Blueprint $table) {
                $table->id('id_solicitud');
                $table->unsignedBigInteger('id_cliente_usuario')->nullable();
                $table->unsignedBigInteger('id_categoria_servicio')->nullable();
                $table->string('titulo_problema', 200)->nullable();
                $table->text('descripcion_detallada')->nullable();
                $table->decimal('coordenada_latitud', 9, 6)->nullable();
                $table->decimal('coordenada_longitud', 9, 6)->nullable();
                $table->unsignedBigInteger('id_estatus_solicitud')->nullable();
                $table->timestamp('fecha_creacion')->useCurrent();
                $table->unsignedBigInteger('id_tecnico_usuario')->nullable();

                $table->foreign('id_cliente_usuario')->references('id_usuario')->on('usuarios_sistema');
                $table->foreign('id_tecnico_usuario')->references('id_usuario')->on('usuarios_sistema');
                $table->foreign('id_categoria_servicio')->references('id_categoria')->on('catalogo_servicios_oficio');
                $table->foreign('id_estatus_solicitud')->references('id_estatus')->on('estatus_solicitud_maestro');
            });
        }

        // propuestas_cotizacion
        if (!Schema::hasTable('propuestas_cotizacion')) {
            Schema::create('propuestas_cotizacion', function (Blueprint $table) {
                $table->id('id_propuesta');
                $table->unsignedBigInteger('id_solicitud')->nullable();
                $table->unsignedBigInteger('id_tecnico_usuario')->nullable();
                $table->decimal('monto_presupuestado', 12, 2)->nullable();
                $table->text('comentario_propuesta')->nullable();
                $table->unsignedBigInteger('id_estatus_propuesta')->nullable();

                $table->foreign('id_solicitud')->references('id_solicitud')->on('solicitudes_servicio');
                $table->foreign('id_tecnico_usuario')->references('id_usuario')->on('usuarios_sistema');
                $table->foreign('id_estatus_propuesta')->references('id_estatus')->on('estatus_cotizacion_maestro');
            });
        }

        // transacciones_servicio
        if (!Schema::hasTable('transacciones_servicio')) {
            Schema::create('transacciones_servicio', function (Blueprint $table) {
                $table->id('id_transaccion');
                $table->unsignedBigInteger('id_solicitud')->unique()->nullable();
                $table->unsignedBigInteger('id_cliente_usuario')->nullable();
                $table->unsignedBigInteger('id_tecnico_usuario')->nullable();
                $table->decimal('monto_total_pagado', 12, 2)->nullable();
                $table->decimal('monto_comision_plataforma', 12, 2)->nullable();
                $table->decimal('monto_neto_tecnico', 12, 2)->nullable();
                $table->timestamp('fecha_pago')->useCurrent();

                $table->foreign('id_solicitud')->references('id_solicitud')->on('solicitudes_servicio');
                $table->foreign('id_cliente_usuario')->references('id_usuario')->on('usuarios_sistema');
                $table->foreign('id_tecnico_usuario')->references('id_usuario')->on('usuarios_sistema');
            });
        }

        // resenas_y_valoraciones
        if (!Schema::hasTable('resenas_y_valoraciones')) {
            Schema::create('resenas_y_valoraciones', function (Blueprint $table) {
               $table->id('id_resena');
               $table->unsignedBigInteger('id_solicitud')->unique()->nullable();
               $table->unsignedBigInteger('id_tecnico_usuario')->nullable();
               $table->unsignedBigInteger('id_cliente_evaluador')->nullable();
               $table->integer('puntuacion_estrellas')->nullable();
               $table->text('comentario_feedback')->nullable();
               $table->timestamp('fecha_publicacion')->useCurrent();

               $table->foreign('id_solicitud')->references('id_solicitud')->on('solicitudes_servicio');
               $table->foreign('id_tecnico_usuario')->references('id_usuario')->on('usuarios_sistema');
               $table->foreign('id_cliente_evaluador')->references('id_usuario')->on('usuarios_sistema');
            });
        }

        // historial_estatus_solicitud
        if (!Schema::hasTable('historial_estatus_solicitud')) {
            Schema::create('historial_estatus_solicitud', function (Blueprint $table) {
                $table->id('id_historial');
                $table->unsignedBigInteger('id_solicitud')->nullable();
                $table->unsignedBigInteger('id_estatus')->nullable();
                $table->timestamp('fecha_cambio')->useCurrent();
                $table->unsignedBigInteger('cambiado_por_usuario')->nullable();

                $table->foreign('id_solicitud')->references('id_solicitud')->on('solicitudes_servicio');
                $table->foreign('id_estatus')->references('id_estatus')->on('estatus_solicitud_maestro');
                $table->foreign('cambiado_por_usuario')->references('id_usuario')->on('usuarios_sistema');
            });
        }
        
        // canales_chat
        if (!Schema::hasTable('canales_chat')) {
            Schema::create('canales_chat', function (Blueprint $table) {
                $table->id('id_canal');
                $table->unsignedBigInteger('id_solicitud')->nullable();
                $table->timestamp('fecha_creacion')->useCurrent();

                $table->foreign('id_solicitud')->references('id_solicitud')->on('solicitudes_servicio');
            });
        }

        // log_mensajeria
        if (!Schema::hasTable('log_mensajeria')) {
            Schema::create('log_mensajeria', function (Blueprint $table) {
                $table->id('id_mensaje');
                $table->unsignedBigInteger('id_canal')->nullable();
                $table->unsignedBigInteger('id_remitente_usuario')->nullable();
                $table->text('cuerpo_mensaje')->nullable();
                $table->timestamp('timestamp_envio')->useCurrent();

                $table->foreign('id_canal')->references('id_canal')->on('canales_chat');
                $table->foreign('id_remitente_usuario')->references('id_usuario')->on('usuarios_sistema');
            });
        }

        // pagos_suscripciones
        if (!Schema::hasTable('pagos_suscripciones')) {
            Schema::create('pagos_suscripciones', function (Blueprint $table) {
                $table->id('id_pago');
                $table->unsignedBigInteger('id_usuario')->nullable();
                $table->unsignedBigInteger('id_plan')->nullable();
                $table->decimal('monto_pagado', 10, 2)->nullable();
                $table->timestamp('fecha_inicio')->useCurrent();
                $table->timestamp('fecha_fin')->nullable();
                $table->string('estado_pago', 50)->nullable();

                $table->foreign('id_usuario')->references('id_usuario')->on('usuarios_sistema');
                $table->foreign('id_plan')->references('id_plan')->on('planes_suscripcion');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos_suscripciones');
        Schema::dropIfExists('log_mensajeria');
        Schema::dropIfExists('canales_chat');
        Schema::dropIfExists('historial_estatus_solicitud');
        Schema::dropIfExists('resenas_y_valoraciones');
        Schema::dropIfExists('transacciones_servicio');
        Schema::dropIfExists('propuestas_cotizacion');
        Schema::dropIfExists('solicitudes_servicio');
        Schema::dropIfExists('tecnico_oficios');
        Schema::dropIfExists('expediente_tecnico');
        Schema::dropIfExists('planes_suscripcion');
        Schema::dropIfExists('estatus_solicitud_maestro');
        Schema::dropIfExists('estatus_cotizacion_maestro');
        Schema::dropIfExists('catalogo_servicios_oficio');
    }
};
