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
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            // Agregamos los campos que tu compañero metió en el modelo
            // Usamos nullable() para no romper registros existentes
            $table->string('oficio', 100)->nullable()->after('telefono_movil');
            $table->text('descripcion')->nullable()->after('oficio');
            $table->string('ubicacion_nombre', 255)->nullable()->after('descripcion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios_sistema', function (Blueprint $table) {
            $table->dropColumn(['oficio', 'descripcion', 'ubicacion_nombre']);
        });
    }
};