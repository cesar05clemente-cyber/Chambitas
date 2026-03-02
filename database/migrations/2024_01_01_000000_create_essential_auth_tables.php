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
        // 1. Roles (Lookup)
        if (!Schema::hasTable('roles_sistema')) {
            Schema::create('roles_sistema', function (Blueprint $table) {
                $table->id('id_rol');
                $table->string('nombre_rol')->nullable();
            });
            // Insert default roles if possible
            DB::table('roles_sistema')->insert([
                ['id_rol' => 1, 'nombre_rol' => 'Admin'],
                ['id_rol' => 2, 'nombre_rol' => 'Chambeador'],
                ['id_rol' => 3, 'nombre_rol' => 'Cliente'],
            ]);
        }

        // 2. Status Verification (Lookup)
        if (!Schema::hasTable('estatus_verificacion_maestro')) {
            Schema::create('estatus_verificacion_maestro', function (Blueprint $table) {
                $table->id('id_estatus');
                $table->string('descripcion')->nullable();
            });
             DB::table('estatus_verificacion_maestro')->insert([
                ['id_estatus' => 1, 'descripcion' => 'Pendiente'],
                ['id_estatus' => 2, 'descripcion' => 'Aprobado'],
                ['id_estatus' => 3, 'descripcion' => 'Rechazado'],
            ]);
        }

        // 3. Usuarios Sistema
        if (!Schema::hasTable('usuarios_sistema')) {
            Schema::create('usuarios_sistema', function (Blueprint $table) {
                $table->id('id_usuario');
                $table->integer('id_rol')->default(3); // Default to Client
                $table->string('nombre_completo')->nullable();
                $table->string('email_contacto')->unique();
                $table->string('telefono_movil')->nullable();
                $table->string('google_id')->nullable()->unique();
                $table->string('avatar')->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->dateTime('fecha_registro')->useCurrent();
                $table->rememberToken();
                // $table->foreign('id_rol')->references('id_rol')->on('roles_sistema'); // Optional constraint
            });
        }

        // 4. Credenciales Acceso
        if (!Schema::hasTable('credenciales_acceso')) {
            Schema::create('credenciales_acceso', function (Blueprint $table) {
                $table->id('id_acceso');
                $table->unsignedBigInteger('id_usuario');
                $table->string('password_hash');
                $table->foreign('id_usuario')->references('id_usuario')->on('usuarios_sistema')->onDelete('cascade');
            });
        }

        // 5. Validacion Identidad KYC
        if (!Schema::hasTable('validacion_identidad_kyc')) {
            Schema::create('validacion_identidad_kyc', function (Blueprint $table) {
                $table->id('id_verificacion');
                $table->unsignedBigInteger('id_usuario');
                $table->string('documento_tipo')->nullable();
                $table->string('archivo_url')->nullable();
                $table->integer('id_estatus_validacion')->default(1); // Pending
                $table->dateTime('fecha_subida')->useCurrent();
                
                $table->foreign('id_usuario')->references('id_usuario')->on('usuarios_sistema')->onDelete('cascade');
                // $table->foreign('id_estatus_validacion')->references('id_estatus')->on('estatus_verificacion_maestro');
            });
        }
        
        // 6. Notifications (Laravel standard)
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('validacion_identidad_kyc');
        Schema::dropIfExists('credenciales_acceso');
        Schema::dropIfExists('usuarios_sistema');
        Schema::dropIfExists('estatus_verificacion_maestro');
        Schema::dropIfExists('roles_sistema');
    }
};
